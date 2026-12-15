<x-admin.layouts.app :title="__('Add Popular Route')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Add Popular Route') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Create a new popular route shown on the public website.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.popular-routes.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @include('admin.popular-routes._form')

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Add Route') }}</x-admin.button>
            <a href="{{ route('admin.popular-routes.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
