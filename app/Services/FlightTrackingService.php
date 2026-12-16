<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Live flight status for airport pickups, from AeroDataBox
 * (https://aerodatabox.com). The free plans have a small monthly quota, so
 * every lookup is cached and a booking is only re-checked when its stored
 * status is stale and the pickup is close.
 */
class FlightTrackingService
{
    /** How long one API answer is reused for the same flight and day. */
    private const CACHE_MINUTES = 30;

    /** After a failed call, wait this long before trying the API again. */
    private const ERROR_CACHE_MINUTES = 10;

    /** A booking's stored status is refreshed after this many minutes. */
    private const STALE_MINUTES = 60;

    public function isConfigured(): bool
    {
        return filled(config('services.aerodatabox.key'));
    }

    /** "ek 202" → "EK202"; null when it doesn't look like a flight number. */
    public static function normalizeNumber(?string $number): ?string
    {
        $clean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $number));

        return preg_match('/^[A-Z0-9]{2}[A-Z]?\d{1,4}[A-Z]?$/', $clean) ? $clean : null;
    }

    /**
     * Refreshes the booking's stored flight status when it is missing or
     * stale and the pickup is between 12 hours ago and 2 days ahead.
     */
    public function refreshIfStale(Booking $booking): void
    {
        if (! $booking->flight_number || ! $this->isConfigured() || ! $booking->pickup_datetime) {
            return;
        }

        $hoursAway = now()->diffInHours($booking->pickup_datetime, false);
        $inWindow = $hoursAway >= -12 && $hoursAway <= 48;
        $neverChecked = $booking->flight_checked_at === null;
        $stale = $booking->flight_checked_at?->lt(now()->subMinutes(self::STALE_MINUTES)) ?? true;

        if (($inWindow && $stale) || ($neverChecked && $hoursAway <= 24 * 7 && $hoursAway >= -12)) {
            $this->refresh($booking);
        }
    }

    /** Looks the flight up now and stores the result on the booking. */
    public function refresh(Booking $booking, bool $force = false): ?array
    {
        if (! $booking->flight_number || ! $this->isConfigured()) {
            return null;
        }

        $info = $this->lookup($booking->flight_number, $booking->pickup_datetime ?? now(), $force);

        $booking->forceFill([
            'flight_info' => $info ?? ['not_found' => true],
            'flight_checked_at' => now(),
        ])->saveQuietly();

        return $info;
    }

    /**
     * One flight on one day, normalised. Returns null when the API has no
     * such flight or can't be reached.
     */
    public function lookup(string $flightNumber, Carbon $pickup, bool $force = false): ?array
    {
        $number = self::normalizeNumber($flightNumber);

        if (! $number) {
            return null;
        }

        $date = $pickup->format('Y-m-d');
        $cacheKey = "flight-status.{$number}.{$date}";

        if ($force) {
            Cache::forget($cacheKey);
        }

        // The cache holds the flight, 'none' (no such flight that day) or
        // 'error' (API unreachable) — so a slow or failing API isn't called
        // again on every page view.
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return $cached;
        }

        if ($cached === 'none' || $cached === 'error') {
            return null;
        }

        $flights = $this->request("/flights/number/{$number}/{$date}", [
            'withAircraftImage' => 'false',
            'withLocation' => 'false',
        ]);

        if ($flights === null) {
            Cache::put($cacheKey, 'error', now()->addMinutes(self::ERROR_CACHE_MINUTES));

            return null;
        }

        // A flight number can have several legs a day — take the one
        // landing closest to the booked pickup time.
        $best = collect(is_array($flights) ? $flights : [])
            ->filter(fn ($f) => is_array($f))
            ->sortBy(function ($f) use ($pickup) {
                $arrival = $this->time($f['arrival'] ?? [], 'scheduled');

                return $arrival ? abs($arrival->diffInMinutes($pickup, false)) : PHP_INT_MAX;
            })
            ->first();

        $info = $best ? $this->normalize($best) : null;

        Cache::put($cacheKey, $info ?? 'none', now()->addMinutes(self::CACHE_MINUTES));

        return $info;
    }

    /** Quick key check for the Integrations page. */
    public function test(string $key, string $provider): array
    {
        try {
            $response = $this->client($key, $provider, timeout: 20)
                ->retry(2, 500, throw: false)
                ->get($this->baseUrl($provider).'/flights/number/BA117/'.now()->format('Y-m-d'));
        } catch (Throwable $e) {
            $timedOut = str_contains($e->getMessage(), 'cURL error 28');

            return ['ok' => false, 'message' => $timedOut
                ? 'AeroDataBox did not answer in time. Please press Test again — the first call can be slow. If it keeps failing, your hosting may be blocking outgoing connections to '.parse_url($this->baseUrl($provider), PHP_URL_HOST).'.'
                : 'Could not reach AeroDataBox: '.$e->getMessage()];
        }

        if (in_array($response->status(), [200, 204], true)) {
            return ['ok' => true, 'message' => 'Connected to AeroDataBox — the key works.'];
        }

        if (in_array($response->status(), [401, 403], true)) {
            return ['ok' => false, 'message' => 'AeroDataBox refused the key ('.$response->status().'). Check the key and that you are subscribed to a plan (the free one is fine).'];
        }

        if ($response->status() === 429) {
            return ['ok' => false, 'message' => 'The key works, but the monthly or per-second limit is used up (429).'];
        }

        return ['ok' => false, 'message' => 'AeroDataBox answered with status '.$response->status().'.'];
    }

    private function request(string $path, array $query = []): mixed
    {
        $provider = (string) config('services.aerodatabox.provider', 'rapidapi');

        try {
            $response = $this->client((string) config('services.aerodatabox.key'), $provider)
                ->get($this->baseUrl($provider).$path, $query);
        } catch (Throwable $e) {
            Log::warning('AeroDataBox request failed', ['path' => $path, 'error' => $e->getMessage()]);

            return null;
        }

        if ($response->status() === 204) {
            return [];
        }

        if (! $response->successful()) {
            Log::warning('AeroDataBox error', ['path' => $path, 'status' => $response->status()]);

            return null;
        }

        return $response->json();
    }

    private function client(string $key, string $provider, int $timeout = 12)
    {
        $headers = match ($provider) {
            'apimarket' => ['x-api-market-key' => $key],
            'direct' => [(config('services.aerodatabox.auth_header') ?: 'X-Api-Key') => $key],
            default => ['X-RapidAPI-Key' => $key, 'X-RapidAPI-Host' => 'aerodatabox.p.rapidapi.com'],
        };

        // IPv4 only: on many shared hosts an IPv6 route exists in DNS but not
        // on the network, and the request then hangs until it times out.
        return Http::withHeaders($headers)
            ->acceptJson()
            ->withOptions(['force_ip_resolve' => 'v4'])
            ->timeout($timeout)
            ->connectTimeout(6);
    }

    private function baseUrl(string $provider): string
    {
        return rtrim(match ($provider) {
            'apimarket' => 'https://prod.api.market/api/v1/aedbx/aerodatabox',
            'direct' => (string) (config('services.aerodatabox.base_url') ?: 'https://api.aerodatabox.com'),
            default => 'https://aerodatabox.p.rapidapi.com',
        }, '/');
    }

    private function normalize(array $f): array
    {
        $dep = $f['departure'] ?? [];
        $arr = $f['arrival'] ?? [];

        $scheduled = $this->time($arr, 'scheduled');
        $expected = $this->time($arr, 'revised') ?? $this->time($arr, 'predicted');
        $landed = $this->time($arr, 'runway') ?? $this->time($arr, 'actual');

        $delay = ($scheduled && ($landed ?? $expected))
            ? (int) round($scheduled->diffInMinutes($landed ?? $expected, false))
            : null;

        return [
            'number' => $f['number'] ?? null,
            'airline' => $f['airline']['name'] ?? null,
            'status' => $f['status'] ?? 'Unknown',
            'aircraft' => $f['aircraft']['model'] ?? null,
            'from' => $this->airport($dep['airport'] ?? []),
            'to' => $this->airport($arr['airport'] ?? []),
            'departed_at' => $this->stamp($this->time($dep, 'runway') ?? $this->time($dep, 'revised') ?? $this->time($dep, 'scheduled')),
            'scheduled_arrival' => $this->stamp($scheduled),
            'expected_arrival' => $this->stamp($expected),
            'landed_at' => $this->stamp($landed),
            'delay_minutes' => $delay,
            'terminal' => $arr['terminal'] ?? null,
            'gate' => $arr['gate'] ?? null,
            'baggage_belt' => $arr['baggageBelt'] ?? null,
        ];
    }

    private function airport(array $airport): array
    {
        return [
            'code' => $airport['iata'] ?? $airport['icao'] ?? null,
            'name' => $airport['name'] ?? null,
            'city' => $airport['municipalityName'] ?? null,
        ];
    }

    /**
     * Reads a time from either response shape AeroDataBox has used:
     * {scheduledTime: {local, utc}} or scheduledTimeLocal / scheduledTimeUtc.
     */
    private function time(array $movement, string $kind): ?Carbon
    {
        $value = $movement["{$kind}Time"]['local'] ?? $movement["{$kind}TimeLocal"] ?? null;

        if (! $value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (Throwable) {
            return null;
        }
    }

    /** Local airport time, kept with its offset so it shows as the airport's clock. */
    private function stamp(?Carbon $time): ?string
    {
        return $time?->format('Y-m-d H:i P');
    }
}
