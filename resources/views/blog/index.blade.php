@php
    $search = $search ?? null;
    $heading = $search ? __('Search Results') : (isset($activeCategory) ? $activeCategory->name : (isset($activeTag) ? '#'.$activeTag->name : __('Blog')));
    $description = isset($activeCategory) ? $activeCategory->description : null;
@endphp

<x-layouts.public :title="$heading" :description="$description">
    <x-page-header :title="$heading"
        :subtitle="$search ? __('Showing results for').' “'.$search.'”' : ($description ?: __('Travel tips, industry insights and news from our chauffeurs.'))"
        :items="[['label' => __('Home'), 'url' => route('pages.home')], ['label' => __('Blog'), 'url' => (isset($activeCategory) || isset($activeTag) || $search) ? route('blog.index') : null]] + ((isset($activeCategory) || isset($activeTag) || $search) ? [2 => ['label' => $heading, 'url' => null]] : [])">
        <form method="GET" action="{{ route('blog.index') }}" class="mt-7 max-w-xl">
            <label class="ls-search block !w-full">
                <x-icon name="search" class="ls-search__icon h-4 w-4" />
                <input type="search" name="search" value="{{ $search }}" placeholder="{{ __('Search articles...') }}" aria-label="{{ __('Search articles...') }}">
            </label>
        </form>
    </x-page-header>

    <section class="ls-section">
        <div class="ls-container">
            @if ($featuredPosts->isNotEmpty())
                <div class="mb-12">
                    <h2 class="ls-route-group__title">{{ __('Featured') }}</h2>
                    <div class="ls-grid-3">
                        @foreach ($featuredPosts as $post)
                            <x-blog.post-card :post="$post" />
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="ls-blog-layout">
                <div>
                    <h2 class="ls-route-group__title">{{ __('Latest Articles') }}</h2>
                    <div class="ls-grid-2">
                        @forelse ($posts as $post)
                            <x-blog.post-card :post="$post" />
                        @empty
                            <p class="col-span-full py-10 text-center text-luxury-muted">
                                {{ $search ? __('No articles match your search.') : __('No posts found.') }}
                            </p>
                        @endforelse
                    </div>

                    @if ($posts->hasPages())
                        <div class="mt-10 flex items-center justify-between gap-3 text-sm text-luxury-muted">
                            @if ($posts->onFirstPage())
                                <span class="ls-btn ls-btn--outline ls-btn--sm opacity-40">{{ __('Previous') }}</span>
                            @else
                                <a href="{{ $posts->previousPageUrl() }}" class="ls-btn ls-btn--outline ls-btn--sm">{{ __('Previous') }}</a>
                            @endif
                            <p>{{ __('Page :current of :last', ['current' => $posts->currentPage(), 'last' => $posts->lastPage()]) }}</p>
                            @if ($posts->hasMorePages())
                                <a href="{{ $posts->nextPageUrl() }}" class="ls-btn ls-btn--outline ls-btn--sm">{{ __('Next') }}</a>
                            @else
                                <span class="ls-btn ls-btn--outline ls-btn--sm opacity-40">{{ __('Next') }}</span>
                            @endif
                        </div>
                    @endif
                </div>

                <x-blog.sidebar :categories="$categories" :popular-posts="$popularPosts" :tags="$tags" />
            </div>
        </div>
    </section>
</x-layouts.public>
