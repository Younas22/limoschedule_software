<x-admin.layouts.app :title="__('New Booking')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('New Booking') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Create a reservation for a customer.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.bookings.store') }}">
        @csrf

        @include('admin.bookings._form', ['booking' => null])

        <div class="la-formfoot">
            <a href="{{ route('admin.bookings.index') }}" class="la-btn la-btn--secondary">
                {{ __('Cancel') }}
            </a>
            <x-admin.button type="submit" variant="primary">{{ __('Create Booking') }}</x-admin.button>
        </div>
    </form>
</x-admin.layouts.app>
