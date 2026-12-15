<x-admin.layouts.app :title="__('Dashboard')">
    @php
        $quickActions = [];
        if (\Illuminate\Support\Facades\Route::has('admin.bookings.create') && auth()->guard('admin')->user()?->hasPermission('bookings.create')) {
            $quickActions[] = ['label' => __('New Booking'), 'route' => 'admin.bookings.create', 'icon' => 'calendar'];
        }
        if (auth()->guard('admin')->user()?->hasPermission('drivers.view')) {
            $quickActions[] = ['label' => __('Dispatch'), 'route' => 'admin.fleet.index', 'icon' => 'car'];
        }
        if (auth()->guard('admin')->user()?->hasPermission('drivers.create')) {
            $quickActions[] = ['label' => __('Add Driver'), 'route' => 'admin.drivers.create', 'icon' => 'id'];
        }
        if (auth()->guard('admin')->user()?->hasPermission('customers.create')) {
            $quickActions[] = ['label' => __('Add Customer'), 'route' => 'admin.customers.create', 'icon' => 'users'];
        }
        if (auth()->guard('admin')->user()?->hasPermission('vehicles.create')) {
            $quickActions[] = ['label' => __('Add Vehicle'), 'route' => 'admin.vehicles.create', 'icon' => 'car'];
        }
        if (auth()->guard('admin')->user()?->hasPermission('reports.view')) {
            $quickActions[] = ['label' => __('Reports'), 'route' => 'admin.reports.index', 'icon' => 'bar-chart'];
        }

        $quickIcons = [
            'calendar' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
            'car' => 'M8 17a2 2 0 11-4 0 2 2 0 014 0zM20 17a2 2 0 11-4 0 2 2 0 014 0zM6 17H4v-4l1.5-4.5A2 2 0 017.4 7h9.2a2 2 0 011.9 1.5L20 13v4h-2m-12 0h8m-8 0H4',
            'id' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-4-4',
            'users' => 'M17 20h5v-2a3 3 0 00-5.36-1.86M9 20H4v-2a3 3 0 015.36-1.86m0 0a4 4 0 116.36 0M7 10a4 4 0 118 0 4 4 0 01-8 0z',
            'bar-chart' => 'M3 13.125c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        ];
    @endphp

    @php
        $adminUser = auth()->guard('admin')->user();
        $weekMax = max(1, $weekly->max('total'));
        $weekTotal = $weekly->sum('total');
    @endphp

    {{-- Greeting --}}
    <div class="la-pagehead">
        <div>
            <p class="text-sm font-semibold text-luxury-gold">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h2 class="la-pagehead__title mt-1">{{ __('Welcome back, :name', ['name' => \Illuminate\Support\Str::before($adminUser->name, ' ')]) }} 👋</h2>
            <p class="la-pagehead__sub">{{ __("Here's what needs your attention today.") }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.bookings.index') }}" class="la-btn la-btn--secondary">{{ __('All bookings') }}</a>
            @if (\Illuminate\Support\Facades\Route::has('admin.bookings.create') && $adminUser?->hasPermission('bookings.create'))
                <a href="{{ route('admin.bookings.create') }}" class="la-btn la-btn--primary"><x-icon name="plus" class="h-4 w-4" />{{ __('New booking') }}</a>
            @endif
        </div>
    </div>

    {{-- Today: the numbers that need action — each one opens the matching list. --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-admin.stat-card :label="__('Active rides')" :value="number_format($activeRides)" :trend="__('On the road right now')" tone="blue" :href="route('admin.bookings.index', ['status' => 'in_progress'])">
            <x-icon name="car" class="h-5 w-5" />
        </x-admin.stat-card>
        <x-admin.stat-card :label="__('Pending')" :value="number_format($pendingBookings)" :trend="__('Waiting for confirmation')" tone="amber" :href="route('admin.bookings.index', ['status' => 'pending'])">
            <x-icon name="clock" class="h-5 w-5" />
        </x-admin.stat-card>
        <x-admin.stat-card :label="__('Unassigned')" :value="number_format($unassignedBookings)" :trend="__('Need a driver')" :tone="$unassignedBookings > 0 ? 'red' : null" :href="route('admin.fleet.index')">
            <x-icon name="user" class="h-5 w-5" />
        </x-admin.stat-card>
        <x-admin.stat-card :label="__('Today\'s revenue')" :value="currency($todayRevenue)" :trend="__(':count bookings today', ['count' => $todayBookings])" tone="green">
            <x-icon name="cash" class="h-5 w-5" />
        </x-admin.stat-card>
    </div>

    {{-- Quick actions --}}
    @if (! empty($quickActions))
        <div class="la-quickgrid mt-6">
            @foreach ($quickActions as $action)
                <a href="{{ route($action['route']) }}" class="la-quickbtn">
                    <span class="la-quickbtn__icon">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $quickIcons[$action['icon']] }}" /></svg>
                    </span>
                    <span class="truncate">{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    @endif

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-3">
        {{-- Recent bookings --}}
        <div class="la-card xl:col-span-2">
            <div class="la-card__head">
                <div>
                    <h3 class="la-card__title">{{ __('Recent bookings') }}</h3>
                    <p class="la-card__sub">{{ __('The latest requests from your website and team.') }}</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="la-link">{{ __('View all') }}</a>
            </div>

            @if ($recentBookings->isNotEmpty())
                <div class="la-list">
                    @foreach ($recentBookings as $booking)
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="la-row">
                            <span class="la-avatar">{{ strtoupper(substr($booking->customer?->name ?? 'G', 0, 1)) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-bold text-luxury-white">{{ $booking->customer?->name ?? __('Guest') }}</span>
                                    <x-admin.booking-status :status="$booking->status" />
                                </span>
                                <span class="mt-0.5 block truncate text-xs text-luxury-muted">
                                    {{ $booking->booking_number }} &middot; {{ $booking->pickup_datetime->format('M d, H:i') }} &middot; {{ $booking->driver?->name ?? __('No driver yet') }}
                                </span>
                            </span>
                            <span class="shrink-0 text-end">
                                <span class="block text-sm font-extrabold text-luxury-white">{{ currency($booking->fare_amount) }}</span>
                                <span class="block text-[11px] capitalize text-luxury-muted">{{ __(\App\Models\Booking::PAYMENT_STATUSES[$booking->payment_status] ?? $booking->payment_status) }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="la-empty">{{ __('No bookings yet.') }}</p>
            @endif
        </div>

        <div class="space-y-6">
            {{-- Last 7 days --}}
            <div class="la-card">
                <div class="la-card__head">
                    <div>
                        <h3 class="la-card__title">{{ __('Last 7 days') }}</h3>
                        <p class="la-card__sub">{{ __(':count rides by pickup date', ['count' => $weekTotal]) }}</p>
                    </div>
                </div>
                <div class="la-card__body">
                    <svg viewBox="0 0 280 120" class="h-32 w-full" role="img" aria-label="{{ __('Bookings in the last 7 days') }}">
                        @foreach ($weekly as $i => $day)
                            @php $h = $day['total'] > 0 ? max(6, round(($day['total'] / $weekMax) * 90)) : 3; @endphp
                            <rect x="{{ 8 + $i * 39 }}" y="{{ 96 - $h }}" width="26" height="{{ $h }}" rx="6"
                                class="{{ $loop->last ? 'fill-luxury-gold' : 'fill-luxury-gold/35' }}"><title>{{ $day['label'] }}: {{ $day['total'] }}</title></rect>
                            <text x="{{ 21 + $i * 39 }}" y="114" text-anchor="middle" class="fill-luxury-muted text-[10px]">{{ $day['label'] }}</text>
                        @endforeach
                    </svg>
                </div>
            </div>

            {{-- Live fleet --}}
            <a href="{{ route('admin.fleet.index') }}" class="la-card block transition hover:border-luxury-gold/50">
                <div class="la-card__body flex items-center gap-4">
                    <span class="la-stat__icon"><x-icon name="map-pin" class="h-5 w-5" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-extrabold text-luxury-white">{{ __('Live fleet') }}</span>
                        <span class="block text-xs text-luxury-muted">{{ __(':online drivers online, :busy currently on a trip.', ['online' => $fleetSummary['online'], 'busy' => $fleetSummary['busy']]) }}</span>
                    </span>
                    <x-icon name="chevron-right" class="h-4 w-4 text-luxury-muted rtl:rotate-180" />
                </div>
            </a>

            {{-- Business totals --}}
            <div class="la-card">
                <div class="la-card__head"><h3 class="la-card__title">{{ __('All-time totals') }}</h3></div>
                <dl class="la-list">
                    @foreach ([
                        ['label' => __('Bookings'), 'value' => number_format($stats['bookings']), 'route' => 'admin.bookings.index'],
                        ['label' => __('Revenue (paid)'), 'value' => currency($stats['revenue']), 'route' => 'admin.reports.index'],
                        ['label' => __('Vehicles'), 'value' => number_format($stats['vehicles']), 'route' => 'admin.vehicles.index'],
                        ['label' => __('Drivers'), 'value' => number_format($stats['drivers']), 'route' => 'admin.drivers.index'],
                        ['label' => __('Customers'), 'value' => number_format($stats['customers']), 'route' => 'admin.customers.index'],
                    ] as $total)
                        <a href="{{ route($total['route']) }}" class="la-row !py-3">
                            <dt class="flex-1 text-sm text-luxury-muted">{{ $total['label'] }}</dt>
                            <dd class="text-sm font-extrabold text-luxury-white">{{ $total['value'] }}</dd>
                        </a>
                    @endforeach
                </dl>
            </div>

            {{-- Browser push --}}
            <div class="la-card">
                <div class="la-card__body flex items-center gap-4">
                    <span class="la-stat__icon"><x-icon name="bell" class="h-5 w-5" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center gap-2 text-sm font-extrabold text-luxury-white">
                            {{ __('Browser push') }}
                            <span class="la-badge {{ $pushStatus->push_notifications_enabled ? 'la-badge--green' : 'la-badge--gray' }}">{{ $pushStatus->push_notifications_enabled ? __('On') : __('Off') }}</span>
                        </span>
                        <span class="block text-xs text-luxury-muted">{{ __(':count active subscriptions', ['count' => number_format($pushSubscriptionCount)]) }}</span>
                    </span>
                    <a href="{{ route('admin.notification-settings.edit') }}" class="la-link">{{ __('Manage') }}</a>
                </div>
            </div>
        </div>
    </div>
</x-admin.layouts.app>
