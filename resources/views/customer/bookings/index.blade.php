<x-customer.layouts.app :title="$heading">
    <div class="la-pagehead">
        <div>
            <h2 class="la-pagehead__title">{{ $heading }}</h2>
            <p class="la-pagehead__sub">{{ __('View, search, and filter your ride history.') }}</p>
        </div>
        <a href="{{ route(\'customer.bookings.create\') }}" class="la-btn la-btn--primary">
            <x-icon name="plus" class="h-4 w-4" />
            {{ __(\'Book a Ride\') }}
        </a>
    </div>

    @include('customer.bookings.partials.tabs', ['active' => 'all'])

    <form method="GET" class="lc-filter">
        <div class="lc-filter__search">
            <x-icon name="search" class="h-4 w-4" />
            <input type="search" name="search" value="{{ $search }}" placeholder="{{ __('Search by booking ID, pickup, or drop-off...') }}" class="la-input">
        </div>

        @if ($showStatusFilter)
            <select name="status" onchange="this.form.submit()"
                class="la-input w-auto">
                <option value="">{{ __('All Statuses') }}</option>
                @foreach ($filterStatuses as $value => $label)
                    <option value="{{ $value }}" @selected($statusFilter === $value)>{{ __($label) }}</option>
                @endforeach
            </select>
        @endif

        <button type="submit" class="la-btn la-btn--primary">
            {{ __('Search') }}
        </button>

        @if ($search || $statusFilter)
            <a href="{{ url()->current() }}" class="la-btn la-btn--ghost">{{ __('Clear') }}</a>
        @endif
    </form>

    {{-- One card list for every screen size — styles: limo-admin.css (.lc-bcard) --}}
    <div class="lc-bookings">
        @forelse ($bookings as $booking)
            <a href="{{ route('customer.bookings.show', $booking) }}" class="lc-bcard">
                <div class="min-w-0">
                    <div class="lc-bcard__top">
                        <p class="lc-bcard__num">{{ $booking->booking_number }}</p>
                        <x-customer.status-badge :status="$booking->status" />
                    </div>
                    <p class="lc-bcard__date mt-1">{{ $booking->pickup_datetime?->format('D, M d, Y · h:i A') }}</p>
                </div>

                <div class="lc-ride__route min-w-0">
                    <span class="lc-ride__dot"></span>
                    <p class="lc-ride__place truncate text-sm">{{ $booking->pickup_location }}</p>
                    <span class="lc-ride__line !h-3"></span>
                    <span></span>
                    <span class="lc-ride__dot lc-ride__dot--end"></span>
                    <p class="lc-ride__place truncate text-sm">{{ $booking->dropoff_location }}</p>
                </div>

                <div class="lc-bcard__foot">
                    <div class="lc-bcard__info">
                        <span><x-icon name="car" class="h-4 w-4 text-luxury-gold" />{{ $booking->vehicle?->category?->name ?? $booking->vehicle?->name ?? '—' }}</span>
                        <span><x-icon name="user" class="h-4 w-4 text-luxury-gold" />{{ $booking->driver?->name ?? __('No driver yet') }}</span>
                        <x-customer.payment-badge :status="$booking->payment_status" />
                    </div>
                    <span class="flex items-center gap-3">
                        <span class="text-base font-extrabold text-luxury-white">{{ currency($booking->fare_amount) }}</span>
                        <span class="la-btn la-btn--secondary la-btn--xs">{{ __('View') }}</span>
                    </span>
                </div>
            </a>
        @empty
            <div class="la-card lc-empty">
                <span class="lc-empty__icon"><x-icon name="car" class="h-6 w-6" /></span>
                <p class="text-sm text-luxury-muted">{{ ($search || $statusFilter) ? __('No bookings match your search.') : __('No bookings found.') }}</p>
                <a href="{{ route('customer.bookings.create') }}" class="la-btn la-btn--primary la-btn--sm">{{ __('Book a Ride') }}</a>
            </div>
        @endforelse
    </div>

    @if ($bookings->hasPages())
        <div class="mt-6 flex items-center justify-between text-sm text-luxury-muted">
            <div>
                @if ($bookings->onFirstPage())
                    <span class="la-btn la-btn--secondary la-btn--sm cursor-not-allowed opacity-40">{{ __('Previous') }}</span>
                @else
                    <a href="{{ $bookings->previousPageUrl() }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Previous') }}</a>
                @endif
            </div>
            <p>{{ __('Page :current of :last', ['current' => $bookings->currentPage(), 'last' => $bookings->lastPage()]) }}</p>
            <div>
                @if ($bookings->hasMorePages())
                    <a href="{{ $bookings->nextPageUrl() }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Next') }}</a>
                @else
                    <span class="la-btn la-btn--secondary la-btn--sm cursor-not-allowed opacity-40">{{ __('Next') }}</span>
                @endif
            </div>
        </div>
    @endif
</x-customer.layouts.app>
