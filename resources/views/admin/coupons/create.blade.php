<x-admin.layouts.app :title="__('Add Coupon')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Add Coupon') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Create a new discount coupon for customers.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.coupons.store') }}" class="space-y-6">
        @csrf
        @include('admin.coupons._form')

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Create Coupon') }}</x-admin.button>
            <a href="{{ route('admin.coupons.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
