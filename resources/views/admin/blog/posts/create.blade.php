<x-admin.layouts.app :title="__('New Post')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('New Post') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Write a new blog post.') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.blog.store') }}" enctype="multipart/form-data">
        @csrf

        @include('admin.blog.posts._form', ['post' => null])

        <div class="la-formfoot">
            <a href="{{ route('admin.blog.index') }}" class="la-btn la-btn--secondary">
                {{ __('Cancel') }}
            </a>
            <x-admin.button type="submit" variant="primary">{{ __('Create Post') }}</x-admin.button>
        </div>
    </form>
</x-admin.layouts.app>
