@php
    // Reviews lives in the mobile menu drawer instead of the bottom bar —
    // it's account/reputation info, not one of the driver's operational
    // tasks (availability, rides, earnings) the bottom bar is for.
    $tabs = [
        ['label' => __('Home'), 'route' => 'driver.dashboard', 'match' => 'driver.dashboard', 'icon' => 'home'],
        ['label' => __('My Rides'), 'route' => 'driver.bookings.index', 'match' => 'driver.bookings.*', 'icon' => 'car'],
        ['label' => __('Earnings'), 'route' => 'driver.earnings.index', 'match' => 'driver.earnings.*', 'icon' => 'cash'],
    ];
@endphp

<nav class="la-bottomnav" aria-label="{{ __('Quick navigation') }}">
        @foreach ($tabs as $tab)
            @php $isActive = request()->routeIs($tab['match']); @endphp
            <a href="{{ route($tab['route']) }}" aria-current="{{ $isActive ? 'page' : 'false' }}"
                class="{{ $isActive ? 'is-active' : '' }}">
                <x-icon name="{{ $tab['icon'] }}" class="h-5 w-5" />
                {{ $tab['label'] }}
            </a>
        @endforeach

        <button type="button" @click="sidebarOpen = true" aria-label="{{ __('Open menu') }}"
            >
            <x-icon name="menu" class="h-5 w-5" />
            {{ __('Menu') }}
        </button>
</nav>
