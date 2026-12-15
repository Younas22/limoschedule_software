<x-customer.layouts.app :title="__('Dashboard')">
    @php
        $firstName = explode(' ', auth()->guard('customer')->user()->name)[0];
        $hour = (int) now(setting('timezone', config('app.timezone')))->format('G');
        $greeting = $hour < 12 ? __('Good morning') : ($hour < 18 ? __('Good afternoon') : __('Good evening'));
        $heroImage = $recommendedVehicles->first(fn ($v) => $v->image_url)?->image_url;

        $quickActions = [
            ['label' => __('Book a Ride'), 'route' => 'customer.bookings.create', 'icon' => 'plus'],
            ['label' => __('My Trips'), 'route' => 'customer.bookings.index', 'icon' => 'car'],
            ['label' => __('Addresses'), 'route' => 'customer.addresses.index', 'icon' => 'map-pin'],
            ['label' => __('Favorites'), 'route' => 'customer.favorites.index', 'icon' => 'heart'],
            ['label' => __('Wallet'), 'route' => 'customer.wallet.index', 'icon' => 'wallet'],
        ];
    @endphp

    {{-- Welcome banner — styles: resources/css/limo-admin.css (.lc-*) --}}
    <section class="lc-hero mb-5">
        @if ($heroImage)
            <img src="{{ $heroImage }}" alt="" class="lc-hero__img">
        @endif
        <div>
            <p class="lc-hero__eyebrow">{{ $greeting }}</p>
            <h2 class="lc-hero__title">{{ __('Welcome back, :name', ['name' => $firstName]) }}</h2>
            <p class="lc-hero__text">{{ $nextRide ? __('Your next ride is on its way — everything you need is below.') : __('Where are we taking you next? Book a premium ride in under a minute.') }}</p>
        </div>
        <div class="lc-hero__actions">
            <a href="{{ route('customer.bookings.create') }}" class="la-btn la-btn--primary">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('Book a Ride') }}
            </a>
            <a href="{{ route('customer.bookings.index') }}" class="lc-hero__ghost">
                <x-icon name="car" class="h-4 w-4" />
                {{ __('My Trips') }}
            </a>
        </div>
    </section>

    {{-- Quick actions --}}
    <div class="la-quickgrid mb-5">
        @foreach ($quickActions as $action)
            <a href="{{ route($action['route']) }}" class="la-quickbtn tap-scale">
                <span class="la-quickbtn__icon"><x-icon name="{{ $action['icon'] }}" class="h-5 w-5" /></span>
                <span class="truncate">{{ $action['label'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="lc-stats mb-5">
        <x-admin.stat-card :label="__('Total Spent')" :value="currency($stats['totalSpent'])">
            <x-icon name="cash" class="h-5 w-5" />
        </x-admin.stat-card>
        <x-admin.stat-card :label="__('Completed Trips')" :value="$stats['completed']" tone="green" :href="route('customer.bookings.completed')">
            <x-icon name="check-circle" class="h-5 w-5" />
        </x-admin.stat-card>
        <x-admin.stat-card :label="__('Upcoming Trips')" :value="$stats['upcoming']" tone="blue" :href="route('customer.bookings.upcoming')">
            <x-icon name="clock" class="h-5 w-5" />
        </x-admin.stat-card>
        <x-admin.stat-card :label="__('Total Bookings')" :value="$stats['total']" tone="amber" :href="route('customer.bookings.index')">
            <x-icon name="car" class="h-5 w-5" />
        </x-admin.stat-card>
    </div>

    <div class="lc-grid">
        <div class="space-y-5">
            {{-- Your ride --}}
            @if ($nextRide)
                <div class="la-card" x-data="countdownTimer('{{ $nextRide->pickup_datetime->toIso8601String() }}')" x-init="if (@js($nextRide->status !== 'in_progress')) start()">
                    <div class="la-card__head flex-wrap">
                        <div class="flex items-center gap-2">
                            <p class="la-card__title">{{ $nextRide->status === 'in_progress' ? __('Your Ride') : __('Your Next Ride') }}</p>
                            <x-customer.status-badge :status="$nextRide->status" />
                        </div>

                        @if ($nextRide->status === 'in_progress')
                            @if ($nextRide->estimated_arrival_at)
                                <span class="lc-pill"><x-icon name="clock" class="h-3.5 w-3.5" />{{ __('Arriving :time', ['time' => $nextRide->estimated_arrival_at->format('h:i A')]) }}</span>
                            @endif
                        @elseif ($nextRideDispatch && $nextRideDispatch['duration_minutes'] !== null)
                            <span class="lc-pill"><x-icon name="car" class="h-3.5 w-3.5" />{{ __('Driver ETA: :min min', ['min' => $nextRideDispatch['duration_minutes']]) }}</span>
                        @else
                            <span class="lc-pill" :class="{ 'animate-pulse': isSoon }"><x-icon name="clock" class="h-3.5 w-3.5" /><span x-text="label"></span></span>
                        @endif
                    </div>

                    <div class="la-card__body space-y-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="lc-ride__route min-w-0 flex-1">
                                <span class="lc-ride__dot"></span>
                                <div class="min-w-0">
                                    <p class="lc-ride__label">{{ __('Pickup') }}</p>
                                    <p class="lc-ride__place">{{ $nextRide->pickup_location }}</p>
                                </div>
                                <span class="lc-ride__line"></span>
                                <span></span>
                                <span class="lc-ride__dot lc-ride__dot--end"></span>
                                <div class="min-w-0">
                                    <p class="lc-ride__label">{{ __('Drop-off') }}</p>
                                    <p class="lc-ride__place">{{ $nextRide->dropoff_location }}</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <p class="lc-ride__label">{{ __('Pickup time') }}</p>
                                <p class="text-sm font-bold text-luxury-white">{{ $nextRide->pickup_datetime->format('M d, Y') }}</p>
                                <p class="text-sm text-luxury-muted">{{ $nextRide->pickup_datetime->format('h:i A') }}</p>
                            </div>
                        </div>

                        <div class="lc-ride__meta">
                            <div class="lc-tile">
                                <span class="lc-tile__media lc-tile__media--round">
                                    @if ($nextRide->driver?->photo_url)
                                        <x-lazy-image :src="$nextRide->driver->photo_url" :alt="$nextRide->driver->name" />
                                    @else
                                        <x-icon name="user" class="h-5 w-5" />
                                    @endif
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="lc-ride__label">{{ __('Driver') }}</p>
                                    <p class="truncate text-sm font-bold text-luxury-white">{{ $nextRide->driver?->name ?? __('Not yet assigned') }}</p>
                                    @if ($nextRide->driver?->average_rating)
                                        <p class="flex items-center gap-1 text-xs text-luxury-muted"><x-icon name="star" class="h-3 w-3 text-luxury-gold" /> {{ $nextRide->driver->average_rating }}</p>
                                    @endif
                                </div>
                                @if ($nextRide->driver?->phone)
                                    <a href="tel:{{ $nextRide->driver->phone }}" class="la-iconbtn" aria-label="{{ __('Call driver') }}">
                                        <x-icon name="phone" class="h-4 w-4" />
                                    </a>
                                @endif
                            </div>

                            <div class="lc-tile">
                                <span class="lc-tile__media">
                                    @if ($nextRide->vehicle?->image_url)
                                        <x-lazy-image :src="$nextRide->vehicle->image_url" :alt="$nextRide->vehicle->name" />
                                    @else
                                        <x-icon name="car" class="h-5 w-5" />
                                    @endif
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="lc-ride__label">{{ __('Vehicle') }}</p>
                                    <p class="truncate text-sm font-bold text-luxury-white">{{ $nextRide->vehicle?->category?->name ?? $nextRide->vehicle?->name ?? '—' }}</p>
                                    @if ($nextRide->vehicle?->plate_number)
                                        <p class="text-xs uppercase tracking-wide text-luxury-muted">{{ $nextRide->vehicle->plate_number }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-luxury-border pt-4">
                            <div>
                                <p class="lc-ride__label">{{ __('Fare') }}</p>
                                <p class="lc-fare">{{ currency($nextRide->fare_amount) }}</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @if ($nextRide->driver?->phone)
                                    <a href="tel:{{ $nextRide->driver->phone }}" class="la-btn la-btn--secondary">
                                        <x-icon name="phone" class="h-4 w-4" />
                                        {{ __('Call Driver') }}
                                    </a>
                                @endif
                                <a href="{{ route('customer.bookings.show', $nextRide) }}" class="la-btn la-btn--primary">
                                    {{ in_array($nextRide->status, ['confirmed', 'assigned', 'in_progress'], true) ? __('Track Ride') : __('View Booking') }}
                                    <x-icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Recent trips --}}
            <div class="la-card">
                <div class="la-card__head">
                    <div>
                        <p class="la-card__title">{{ __('Recent Trips') }}</p>
                        <p class="la-card__sub">{{ __('Your latest bookings at a glance') }}</p>
                    </div>
                    <a href="{{ route('customer.bookings.index') }}" class="la-link">{{ __('View All') }}</a>
                </div>

                @if ($recentBookings->isNotEmpty())
                    <div class="la-list">
                        @foreach ($recentBookings as $booking)
                            <a href="{{ route('customer.bookings.show', $booking) }}" class="la-row">
                                <span class="lc-trip__icon"><x-icon name="car" class="h-5 w-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="whitespace-nowrap text-sm font-bold text-luxury-white">{{ $booking->booking_number }}</p>
                                        <x-customer.status-badge :status="$booking->status" />
                                    </div>
                                    <p class="lc-trip__route mt-0.5">{{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}</p>
                                    <p class="text-xs text-luxury-muted">{{ $booking->pickup_datetime->format('M d, Y · h:i A') }}</p>
                                </div>
                                <p class="lc-trip__amount">{{ currency($booking->fare_amount) }}</p>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="lc-empty">
                        <span class="lc-empty__icon"><x-icon name="car" class="h-6 w-6" /></span>
                        <p class="text-sm text-luxury-muted">{{ __("You haven't made any bookings yet.") }}</p>
                        <a href="{{ route('customer.bookings.create') }}" class="la-btn la-btn--primary la-btn--sm">{{ __('Book your first ride') }}</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-5">
            {{-- Fleet --}}
            @if ($recommendedVehicles->isNotEmpty())
                <div class="la-card">
                    <div class="la-card__head">
                        <div>
                            <p class="la-card__title">{{ __('Our Fleet') }}</p>
                            <p class="la-card__sub">{{ __('Pick a car for your next trip') }}</p>
                        </div>
                    </div>
                    <div class="lc-fleet p-2">
                        @foreach ($recommendedVehicles->take(4) as $vehicle)
                            <a href="{{ route('customer.bookings.create') }}" class="lc-car">
                                <span class="lc-car__img">
                                    @if ($vehicle->image_url)
                                        <x-lazy-image :src="$vehicle->image_url" :alt="$vehicle->name" />
                                    @endif
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-luxury-white">{{ $vehicle->name }}</p>
                                    <p class="truncate text-xs text-luxury-muted">{{ $vehicle->category?->name }}</p>
                                    <p class="mt-1 flex items-center gap-3 text-xs text-luxury-muted">
                                        @if ($vehicle->seats)
                                            <span class="inline-flex items-center gap-1"><x-icon name="users" class="h-3.5 w-3.5" />{{ $vehicle->seats }}</span>
                                        @endif
                                        @if ($vehicle->luggage)
                                            <span class="inline-flex items-center gap-1"><x-icon name="briefcase" class="h-3.5 w-3.5" />{{ $vehicle->luggage }}</span>
                                        @endif
                                    </p>
                                </div>
                                <x-icon name="chevron-right" class="h-4 w-4 text-luxury-muted rtl:rotate-180" />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Help --}}
            <div class="lc-help">
                <p class="text-sm font-bold text-luxury-white">{{ __('Need help with a ride?') }}</p>
                <p class="mt-1 text-sm text-luxury-muted">{{ __('Our team is available around the clock for changes, questions and special requests.') }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @if (Route::has('customer.support.index'))
                        <a href="{{ route('customer.support.index') }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Get support') }}</a>
                    @endif
                    @if (setting('phone'))
                        <a href="tel:{{ setting('phone') }}" class="la-btn la-btn--ghost la-btn--sm">
                            <x-icon name="phone" class="h-4 w-4" />
                            {{ setting('phone') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($nextRide)
        <script>
            function countdownTimer(targetIso) {
                const prefix = @json(__('in'));
                const startingNow = @json(__('Starting now'));

                return {
                    label: '',
                    isSoon: false,
                    timer: null,

                    start() {
                        this.tick();
                        this.timer = setInterval(() => this.tick(), 30000);
                    },

                    tick() {
                        const diffMs = new Date(targetIso).getTime() - Date.now();

                        if (diffMs <= 0) {
                            this.label = startingNow;
                            this.isSoon = true;
                            clearInterval(this.timer);
                            return;
                        }

                        const minutes = Math.floor(diffMs / 60000);
                        const hours = Math.floor(minutes / 60);
                        const days = Math.floor(hours / 24);

                        this.isSoon = minutes <= 60;

                        if (days >= 1) {
                            this.label = `${prefix} ${days}d ${hours % 24}h`;
                        } else if (hours >= 1) {
                            this.label = `${prefix} ${hours}h ${minutes % 60}m`;
                        } else {
                            this.label = `${prefix} ${minutes}m`;
                        }
                    },
                };
            }
        </script>
    @endif
</x-customer.layouts.app>
