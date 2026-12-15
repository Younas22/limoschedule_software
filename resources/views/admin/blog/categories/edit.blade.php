<x-admin.layouts.app :title="__('Edit Blog Category')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Edit Blog Category') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ $category->name }}</p>
    </div>

    <form method="POST" action="{{ route('admin.blog.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.blog.categories._form')

        <div class="flex items-center gap-3">
            <x-admin.button type="submit" variant="primary">{{ __('Update Category') }}</x-admin.button>
            <a href="{{ route('admin.blog.categories.index') }}" class="la-btn la-btn--ghost">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-admin.layouts.app>
