<x-admin.layouts.app :title="__('Add Section — :page', ['page' => $page->name])">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Add Section') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ $page->name }}</p>
    </div>

    <form method="POST" action="{{ route('admin.pages.sections.store', $page) }}" enctype="multipart/form-data">
        @csrf

        @include('admin.pages.sections._form', ['section' => null])

        <div class="la-formfoot">
            <a href="{{ route('admin.pages.edit', $page) }}" class="la-btn la-btn--secondary">
                {{ __('Cancel') }}
            </a>
            <x-admin.button type="submit" variant="primary">{{ __('Add Section') }}</x-admin.button>
        </div>
    </form>
</x-admin.layouts.app>
