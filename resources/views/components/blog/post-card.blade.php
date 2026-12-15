@props(['post'])

<article class="ls-post">
    <a href="{{ route('blog.show', $post->slug) }}" class="ls-post__media">
        @if ($post->featured_image_url)
            <x-lazy-image :src="$post->featured_image_url" :alt="$post->title" img-class="h-full w-full object-cover" />
        @else
            <span class="flex h-full w-full items-center justify-center text-luxury-muted"><x-icon name="pencil" class="h-8 w-8" /></span>
        @endif
    </a>
    <div class="ls-post__body">
        @if ($post->category)
            <a href="{{ route('blog.category', $post->category->slug) }}" class="ls-tag self-start">{{ $post->category->name }}</a>
        @endif
        <h3 class="ls-post__title"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
        <p class="ls-post__excerpt">{{ $post->excerpt_or_summary }}</p>
        <div class="ls-post__meta">
            <span class="flex min-w-0 items-center gap-2">
                @if ($post->author)
                    <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" class="h-6 w-6 shrink-0 rounded-full object-cover">
                @endif
                <span class="truncate">{{ $post->published_at?->format('M d, Y') }} &middot; {{ $post->reading_time }} {{ __('min read') }}</span>
            </span>
            <a href="{{ route('blog.show', $post->slug) }}" class="ls-link-arrow shrink-0 !text-xs">
                {{ __('Read More') }}
                <x-icon name="chevron-right" class="h-3 w-3 rtl:rotate-180" />
            </a>
        </div>
    </div>
</article>
