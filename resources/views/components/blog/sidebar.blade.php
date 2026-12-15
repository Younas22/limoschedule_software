@props(['categories', 'popularPosts', 'tags'])

<aside>
    {{-- Categories --}}
    <div class="ls-side-card">
        <h3 class="ls-side-card__title">{{ __('Categories') }}</h3>
        <ul class="space-y-1">
            @foreach ($categories as $category)
                <li>
                    <a href="{{ route('blog.category', $category->slug) }}" class="flex items-center justify-between rounded-lg px-2 py-1.5 text-sm text-luxury-muted transition hover:bg-luxury-graphite hover:text-luxury-white">
                        <span>{{ $category->name }}</span>
                        <span class="ls-tag">{{ $category->posts_count }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Popular Posts --}}
    @if ($popularPosts->isNotEmpty())
        <div class="ls-side-card">
            <h3 class="ls-side-card__title">{{ __('Popular Posts') }}</h3>
            <ul class="space-y-3">
                @foreach ($popularPosts as $popular)
                    <li>
                        <a href="{{ route('blog.show', $popular->slug) }}" class="group flex items-center gap-3">
                            <span class="flex h-14 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-luxury-graphite">
                                @if ($popular->featured_image_url)
                                    <img src="{{ $popular->featured_image_url }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <x-icon name="pencil" class="h-4 w-4 text-luxury-muted" />
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="line-clamp-2 text-sm font-semibold text-luxury-white group-hover:text-luxury-gold">{{ $popular->title }}</span>
                                <span class="mt-0.5 flex items-center gap-1 text-xs text-luxury-muted">
                                    <x-icon name="eye" class="h-3.5 w-3.5" />
                                    {{ number_format($popular->views_count) }} {{ __('views') }}
                                </span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tags --}}
    @if ($tags->isNotEmpty())
        <div class="ls-side-card">
            <h3 class="ls-side-card__title">{{ __('Tags') }}</h3>
            <div class="flex flex-wrap gap-2">
                @foreach ($tags as $tag)
                    <a href="{{ route('blog.tag', $tag->slug) }}" class="ls-chip !px-3 !py-1.5 !text-xs">#{{ $tag->name }}</a>
                @endforeach
            </div>
        </div>
    @endif
</aside>
