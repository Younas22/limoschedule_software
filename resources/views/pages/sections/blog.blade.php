@props(['section'])

@php
    $settings = $section->blog_settings;
    $featuredPosts = \App\Models\BlogPost::published()->featured()->with('category')->latest('published_at')->limit(3)->get();
    $latestPosts = \App\Models\BlogPost::published()->with('category')
        ->when($featuredPosts->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $featuredPosts->pluck('id')))
        ->latest('published_at')
        ->limit($settings['limit'])
        ->get();
@endphp

@if ($featuredPosts->isNotEmpty() || $latestPosts->isNotEmpty())
    <section class="ls-section">
        <div class="ls-container">
            <div class="ls-section-head--split">
                <x-section-head :eyebrow="__('Journal')" :heading="$section->heading" :subheading="$section->subheading" align="start" class="max-w-2xl" />
                <a href="{{ route('blog.index') }}" class="ls-btn ls-btn--outline shrink-0">
                    {{ __('View All Articles') }}
                    <x-icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" />
                </a>
            </div>

            @if ($featuredPosts->isNotEmpty())
                <div class="mt-10">
                    <h3 class="ls-route-group__title">{{ __('Featured') }}</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($featuredPosts as $post)
                            <x-blog.post-card :post="$post" />
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($latestPosts->isNotEmpty())
                <div class="mt-12">
                    <h3 class="ls-route-group__title">{{ __('Latest Articles') }}</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($latestPosts as $post)
                            <x-blog.post-card :post="$post" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
