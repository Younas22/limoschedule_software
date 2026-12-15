<x-layouts.public :title="$post->meta_title ?: $post->title" :description="$post->meta_description ?: $post->excerpt_or_summary"
    :og-image="$post->featured_image_url" og-type="article" :published-time="$post->published_at?->toIso8601String()"
    :canonical-override="$post->canonical_override" :robots-index="$post->robots_index" :robots-follow="$post->robots_follow">

    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @if ($post->custom_schema)
            {!! $post->custom_schema !!}
        @endif
    </x-slot:head>

    <x-page-header :title="$post->title" :items="[
        ['label' => __('Home'), 'url' => route('pages.home')],
        ['label' => __('Blog'), 'url' => route('blog.index')],
        ['label' => \Illuminate\Support\Str::limit($post->title, 40), 'url' => null],
    ]">
        <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/70">
            @if ($post->category)
                <a href="{{ route('blog.category', $post->category->slug) }}" class="ls-tag">{{ $post->category->name }}</a>
            @endif
            @if ($post->author)
                <span class="flex items-center gap-2">
                    <img src="{{ $post->author->avatar_url }}" alt="{{ $post->author->name }}" class="h-7 w-7 rounded-full object-cover">
                    {{ $post->author->name }}
                </span>
            @endif
            <span>{{ $post->published_at?->format('M d, Y') }}</span>
            <span>{{ $post->reading_time }} {{ __('min read') }}</span>
            <span class="flex items-center gap-1"><x-icon name="eye" class="h-4 w-4" /> {{ number_format($post->views_count) }}</span>
        </div>
    </x-page-header>

    <section class="ls-section">
        <div class="ls-container">
            @if ($post->featured_image_url)
                <div class="ls-article-cover mb-10">
                    <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}">
                </div>
            @endif

            <div class="ls-blog-layout">
                <article class="min-w-0">
                    <div class="mb-8">
                        <x-share-buttons :url="url()->current()" :title="$post->title" />
                    </div>

                    <div class="ls-prose ls-prose--article">
                        {!! $post->body_with_heading_ids !!}
                    </div>

                    @if ($post->tags->isNotEmpty())
                        <div class="mt-10 flex flex-wrap items-center gap-2 border-t border-luxury-border pt-6">
                            @foreach ($post->tags as $tag)
                                <a href="{{ route('blog.tag', $tag->slug) }}" class="ls-chip !px-3 !py-1.5 !text-xs">#{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    @endif

                    @if ($previousPost || $nextPost)
                        <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @if ($previousPost)
                                <a href="{{ route('blog.show', $previousPost->slug) }}" class="ls-info-card flex-col !gap-1">
                                    <span class="flex items-center gap-1 text-xs text-luxury-muted">
                                        <x-icon name="chevron-left" class="h-3.5 w-3.5 rtl:rotate-180" />
                                        {{ __('Previous') }}
                                    </span>
                                    <span class="line-clamp-2 text-sm font-bold text-luxury-white">{{ $previousPost->title }}</span>
                                </a>
                            @else
                                <span></span>
                            @endif
                            @if ($nextPost)
                                <a href="{{ route('blog.show', $nextPost->slug) }}" class="ls-info-card flex-col items-end !gap-1 text-end">
                                    <span class="flex items-center gap-1 text-xs text-luxury-muted">
                                        {{ __('Next') }}
                                        <x-icon name="chevron-right" class="h-3.5 w-3.5 rtl:rotate-180" />
                                    </span>
                                    <span class="line-clamp-2 text-sm font-bold text-luxury-white">{{ $nextPost->title }}</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </article>

                <aside class="space-y-5">
                    @if (! empty($post->table_of_contents))
                        <div class="ls-side-card ls-toc lg:sticky lg:top-24">
                            <h3 class="ls-side-card__title">{{ __('Table of Contents') }}</h3>
                            <nav class="space-y-2 text-sm">
                                @foreach ($post->table_of_contents as $item)
                                    <a href="#{{ $item['id'] }}" class="block text-luxury-muted transition hover:text-luxury-gold {{ $item['level'] === 3 ? 'ps-4 text-xs' : '' }}">{{ $item['text'] }}</a>
                                @endforeach
                            </nav>
                        </div>
                    @endif
                    <div class="ls-cta-card theme-dark-scope !p-6 !text-start">
                        <p class="text-lg font-extrabold">{{ __('Need a ride?') }}</p>
                        <p class="mt-1 text-sm text-white/70">{{ __('Get an instant fare and book a chauffeur in under a minute.') }}</p>
                        <a href="{{ route('pages.home') }}#booking-widget" class="ls-btn ls-btn--primary mt-4 w-full">{{ __('Book Now') }}</a>
                    </div>
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-16">
                    <h2 class="ls-route-group__title">{{ __('Related Posts') }}</h2>
                    <div class="ls-grid-3">
                        @foreach ($related as $relatedPost)
                            <x-blog.post-card :post="$relatedPost" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.public>
