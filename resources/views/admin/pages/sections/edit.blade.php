<x-admin.layouts.app :title="__('Edit Section — :page', ['page' => $page->name])">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Edit Section') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ $page->name }} &middot; {{ $section->type_label }}</p>
    </div>

    <form method="POST" action="{{ route('admin.pages.sections.update', [$page, $section]) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.pages.sections._form', ['section' => $section])

        <div class="la-formfoot">
            <a href="{{ route('admin.pages.edit', $page) }}" class="la-btn la-btn--secondary">
                {{ __('Cancel') }}
            </a>
            <x-admin.button type="submit" variant="primary">{{ __('Update Section') }}</x-admin.button>
        </div>
    </form>
</x-admin.layouts.app>
