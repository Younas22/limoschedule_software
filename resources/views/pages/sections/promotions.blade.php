@props(['section'])

@php
    $promotions = \App\Models\Promotion::active()->get();
@endphp

@if ($promotions->isNotEmpty())
    <section class="ls-section">
        <div class="ls-container">
            @if ($section->heading || $section->subheading)
                <x-section-head :eyebrow="__('Offers')" :heading="$section->heading" :subheading="$section->subheading" />
            @endif

            <div class="ls-grid-3 {{ ($section->heading || $section->subheading) ? 'ls-section-body' : '' }}">
                @foreach ($promotions as $promotion)
                    <a href="{{ $promotion->link_url ? (str_starts_with($promotion->link_url, 'http') ? $promotion->link_url : url($promotion->link_url)) : '#booking-widget' }}"
                        @if ($promotion->link_url && str_starts_with($promotion->link_url, 'http')) target="_blank" rel="noopener" @endif
                        class="ls-promo">
                        @if ($promotion->image_url)
                            <img src="{{ $promotion->image_url }}" alt="" loading="lazy">
                        @endif
                        @if ($promotion->badge_text)
                            <span class="ls-promo__badge">{{ __($promotion->badge_text) }}</span>
                        @endif
                        <h3 class="ls-promo__title">{{ __($promotion->title) }}</h3>
                        @if ($promotion->subtitle)
                            <p class="ls-promo__text">{{ __($promotion->subtitle) }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
