{{-- Included with @include('customer.bookings.partials.tabs', ['active' => 'all']) — $active is one of: all, upcoming, completed, cancelled. --}}
@php
    $tabs = [
        'all' => ['label' => __('All'), 'route' => 'customer.bookings.index', 'icon' => 'car'],
        'upcoming' => ['label' => __('Upcoming'), 'route' => 'customer.bookings.upcoming', 'icon' => 'clock'],
        'completed' => ['label' => __('Completed'), 'route' => 'customer.bookings.completed', 'icon' => 'check-circle'],
        'cancelled' => ['label' => __('Cancelled'), 'route' => 'customer.bookings.cancelled', 'icon' => 'close'],
    ];
@endphp

<nav class="la-tabs mb-5">
    @foreach ($tabs as $key => $tab)
        <a href="{{ route($tab['route']) }}" class="la-tab {{ $active === $key ? 'is-active' : '' }}">
            <x-icon name="{{ $tab['icon'] }}" class="h-4 w-4" />
            {{ $tab['label'] }}
        </a>
    @endforeach
</nav>
