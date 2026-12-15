<x-admin.layouts.app :title="__('Edit Post')">
    <div class="la-pagehead">
        <div>
            <h2 class="la-pagehead__title">{{ __('Edit Post') }}</h2>
            <p class="mt-1 text-sm text-luxury-muted">{{ $post->title }}</p>
        </div>
        @if ($post->status === 'published')
            <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="text-sm text-luxury-gold hover:text-luxury-gold-light">
                {{ __('View Live') }} &rarr;
            </a>
        @endif
    </div>

    <form method="POST" action="{{ route('admin.blog.update', $post) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('admin.blog.posts._form', ['post' => $post])

        <div class="la-formfoot">
            <a href="{{ route('admin.blog.index') }}" class="la-btn la-btn--secondary">
                {{ __('Cancel') }}
            </a>
            <x-admin.button type="submit" variant="primary">{{ __('Update Post') }}</x-admin.button>
        </div>
    </form>
</x-admin.layouts.app>
