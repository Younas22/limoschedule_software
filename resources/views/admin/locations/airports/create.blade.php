<x-admin.layouts.app :title="__('Add Airport')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Add Airport') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Register a new airport pickup point.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.locations.airports.store') }}" class="space-y-6">
        @csrf
        @include('admin.locations.airports._form', ['cities' => $cities])

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Add Airport') }}</x-admin.button>
            <a href="{{ route('admin.locations.airports.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
