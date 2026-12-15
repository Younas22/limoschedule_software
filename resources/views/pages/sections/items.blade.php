@props(['section'])

<section class="ls-section">
    <div class="ls-container">
        <x-section-head :eyebrow="$section->eyebrow ?: (str_contains(strtolower((string) $section->heading), 'service') ? __('What we offer') : __('Why us'))" :heading="$section->heading" :subheading="$section->subheading" />

        <div class="ls-section-body ls-grid-3" x-data="{ armed: false, visible: false }" x-init="armed = true" x-intersect.once="visible = true">
            @foreach ($section->items as $item)
                <div class="ls-feature reveal-up delay-{{ ($loop->index % 6) + 1 }}" :class="{ 'reveal-armed': armed, 'is-visible': visible }">
                    <span class="ls-icon-badge"><x-icon :name="$item['icon'] ?? 'star'" class="h-5 w-5" /></span>
                    <div class="min-w-0">
                        @if (! empty($item['title']))
                            <p class="ls-feature__title">
                                @if (! empty($item['link']))
                                    <a href="{{ str_starts_with($item['link'], 'http') ? $item['link'] : url($item['link']) }}">{{ __($item['title']) }}</a>
                                @else
                                    {{ __($item['title']) }}
                                @endif
                            </p>
                        @endif
                        @if (! empty($item['description']))
                            <p class="ls-feature__text">{{ __($item['description']) }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
