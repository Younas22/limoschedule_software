<x-admin.layouts.app :title="__('Add Currency')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Add Currency') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Register a new currency for the admin panel.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.currencies.store') }}" class="space-y-6">
        @csrf
        @include('admin.currencies._form')

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Add Currency') }}</x-admin.button>
            <a href="{{ route('admin.currencies.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
