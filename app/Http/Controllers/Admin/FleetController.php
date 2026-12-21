<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Services\DriverDispatchService;
use App\Services\GoogleMapsService;
use App\Services\OfficeLocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FleetController extends Controller
{
    public function __construct(
        private readonly DriverDispatchService $dispatchService,
        private readonly GoogleMapsService $googleMaps,
        private readonly OfficeLocationService $officeLocation,
    ) {}

    public function index(): View
    {
        return view('admin.fleet.index', [
            'rows' => $this->buildRows(),
            'office' => $this->officeLocation->coordinates(),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'rows' => $this->buildRows(),
            'office' => $this->officeLocation->coordinates(),
        ]);
    }

    /**
     * Lightweight feed for the live map, polled every few seconds: only the
     * online drivers, their last GPS fix and their current trip's endpoints.
     * No Google API calls here, so it is cheap to poll often.
     */
    public function positions(): JsonResponse
    {
        $drivers = Driver::active()
            ->where('is_online', true)
            ->with(['vehicle.category'])
            ->orderBy('name')
            ->get()
            ->map(function (Driver $driver) {
                $ride = $driver->activeBooking();
                $hasTripPoints = $ride
                    && $ride->pickup_lat !== null && $ride->pickup_lng !== null
                    && $ride->dropoff_lat !== null && $ride->dropoff_lng !== null;

                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'vehicle' => trim(($driver->vehicle?->name ?? '').' '.($driver->vehicle?->category?->name ? '· '.$driver->vehicle->category->name : '')) ?: null,
                    'category' => $driver->vehicle?->category?->name,
                    'status' => $ride ? 'busy' : 'available',
                    'live' => $driver->hasFreshLocation(),
                    'lat' => $driver->current_lat !== null ? (float) $driver->current_lat : null,
                    'lng' => $driver->current_lng !== null ? (float) $driver->current_lng : null,
                    'updated_at' => $driver->location_updated_at?->toIso8601String(),
                    'trip' => $hasTripPoints ? [
                        'number' => $ride->booking_number,
                        'label' => Str::limit($ride->pickup_location, 28).' → '.Str::limit($ride->dropoff_location, 28),
                        'pickup' => ['lat' => (float) $ride->pickup_lat, 'lng' => (float) $ride->pickup_lng],
                        'dropoff' => ['lat' => (float) $ride->dropoff_lat, 'lng' => (float) $ride->dropoff_lng],
                        'started_at' => $ride->ride_started_at?->toIso8601String(),
                        'ends_at' => $ride->estimated_arrival_at?->toIso8601String(),
                    ] : null,
                ];
            })
            ->values();

        return response()->json([
            'server_time' => now()->toIso8601String(),
            'office' => $this->officeLocation->coordinates(),
            'drivers' => $drivers,
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildRows(): array
    {
        $office = $this->officeLocation->coordinates();

        return Driver::active()
            ->with(['vehicle.category'])
            ->orderByDesc('is_online')
            ->orderBy('name')
            ->get()
            ->map(function (Driver $driver) use ($office) {
                $vehicleCategory = $driver->vehicle?->category?->name;

                // Skip Google/dispatch lookups entirely for offline drivers —
                // there's nothing dispatchable to compute and it would just
                // burn API calls on every poll for drivers who aren't working.
                if (! $driver->is_online) {
                    return [
                        'id' => $driver->id,
                        'name' => $driver->name,
                        'vehicle_category' => $vehicleCategory,
                        'online' => false,
                        'status' => 'offline',
                        'location' => __('Offline'),
                        'lat' => null,
                        'lng' => null,
                        'current_ride' => null,
                        'ride_ends_in_minutes' => null,
                        'distance_from_office_km' => null,
                        'next_pickup' => null,
                        'distance_to_pickup_km' => null,
                        'eta_minutes' => null,
                    ];
                }

                $activeRide = $driver->activeBooking();
                $hasFreshLocation = $driver->hasFreshLocation();

                $distanceFromOffice = ($hasFreshLocation && $office)
                    ? $this->googleMaps->distance((float) $driver->current_lat, (float) $driver->current_lng, $office['lat'], $office['lng'])
                    : null;

                $upcoming = $activeRide ? null : $driver->bookings()
                    ->where('status', 'assigned')
                    ->where('pickup_datetime', '>=', now())
                    ->orderBy('pickup_datetime')
                    ->first();

                $upcomingDispatch = $upcoming ? $this->dispatchService->dispatchInfoFor($upcoming) : null;

                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'vehicle_category' => $vehicleCategory,
                    'online' => true,
                    'status' => $activeRide ? 'busy' : 'available',
                    'location' => $hasFreshLocation
                        ? round((float) $driver->current_lat, 4).', '.round((float) $driver->current_lng, 4)
                        : __('Head Office'),
                    'lat' => $hasFreshLocation ? (float) $driver->current_lat : ($office['lat'] ?? null),
                    'lng' => $hasFreshLocation ? (float) $driver->current_lng : ($office['lng'] ?? null),
                    'current_ride' => $activeRide
                        ? Str::limit($activeRide->pickup_location, 20).' → '.Str::limit($activeRide->dropoff_location, 20)
                        : null,
                    'ride_ends_in_minutes' => $activeRide?->ride_ends_in_minutes,
                    'distance_from_office_km' => $distanceFromOffice['distance_km'] ?? null,
                    'next_pickup' => $upcoming ? Str::limit($upcoming->pickup_location, 24) : null,
                    'distance_to_pickup_km' => $upcomingDispatch['distance_km'] ?? null,
                    'eta_minutes' => $upcomingDispatch['duration_minutes'] ?? null,
                ];
            })
            ->values()
            ->all();
    }
}
