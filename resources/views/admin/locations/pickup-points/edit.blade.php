<x-admin.layouts.app :title="__('Edit Pickup Point')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Edit Pickup Point') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Update the details for :name.', ['name' => $model->name]) }}</p>
    </div>

    <form method="POST" action="{{ route('admin.locations.pickup-points.update', $model) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.locations.pickup-points._form', ['cities' => $cities, 'types' => $types])

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Save Changes') }}</x-admin.button>
            <a href="{{ route('admin.locations.pickup-points.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
