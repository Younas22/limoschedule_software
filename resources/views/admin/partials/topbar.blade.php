@php
    $isDashboard = request()->routeIs('admin.dashboard');
    $canCreateBooking = \Illuminate\Support\Facades\Route::has('admin.bookings.create') && auth()->guard('admin')->user()?->hasPermission('bookings.create')
        && booking_setting('manual_booking_enabled', true);
@endphp

<header class="la-topbar">
    {{-- Mobile: menu on the dashboard, back arrow on inner pages. --}}
    @if ($isDashboard)
        <button type="button" @click="sidebarOpen = true" class="la-iconbtn la-iconbtn--plain lg:hidden" aria-label="{{ __('Menu') }}">
            <x-icon name="menu" class="h-5 w-5" />
        </button>
    @else
        <button type="button" onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ route('admin.dashboard') }}')"
            class="la-iconbtn la-iconbtn--plain lg:hidden" aria-label="{{ __('Back') }}">
            <x-icon name="chevron-left" class="h-5 w-5 rtl:rotate-180" />
        </button>
    @endif

    <div class="la-topbar__title">
        <p class="la-topbar__crumb">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-luxury-gold">{{ __('Admin') }}</a>
            @unless ($isDashboard) <span class="mx-1">/</span> {{ $title ?? '' }} @endunless
        </p>
        <h1 class="la-topbar__h">{{ $title ?? __('Overview') }}</h1>
    </div>

    <div class="la-topbar__actions">
        @if ($canCreateBooking)
            <a href="{{ route('admin.bookings.create') }}" class="la-btn la-btn--primary la-btn--sm la-quick">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('New booking') }}
            </a>
        @endif
        <x-push-notification-badge />
        <span class="hidden items-center gap-2 sm:flex">
            @include('admin.partials.currency-switcher')
            @include('admin.partials.locale-switcher')
        </span>
        @include('admin.partials.theme-toggle')
        @include('admin.partials.notifications')
        @include('admin.partials.profile-menu')
    </div>
</header>
