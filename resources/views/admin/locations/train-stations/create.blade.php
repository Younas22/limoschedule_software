<x-admin.layouts.app :title="__('Add Train Station')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Add Train Station') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Register a new train station pickup point.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.locations.train-stations.store') }}" class="space-y-6">
        @csrf
        @include('admin.locations.train-stations._form', ['cities' => $cities])

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Add Train Station') }}</x-admin.button>
            <a href="{{ route('admin.locations.train-stations.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
