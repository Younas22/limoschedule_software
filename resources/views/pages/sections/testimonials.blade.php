@props(['section'])

@php
    $settings = $section->testimonial_settings;
    $testimonials = \App\Models\Review::approved()
        ->where('rating', '>=', $settings['min_rating'])
        ->whereNotNull('comment')
        ->with(['customer', 'booking'])
        ->orderByDesc('is_featured')
        ->latest()
        ->limit($settings['limit'])
        ->get();
@endphp

@if ($testimonials->isNotEmpty())
    <section class="ls-section ls-section--alt" x-data="testimonialSlider()">
        <div class="ls-container">
            <div class="ls-section-head--split">
                <x-section-head :eyebrow="__('Reviews')" :heading="$section->heading" :subheading="$section->subheading" align="start" class="max-w-2xl" />
                <div class="ls-arrows">
                    <button type="button" @click="scrollPrev" aria-label="{{ __('Previous') }}" class="ls-arrow">
                        <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-180" />
                    </button>
                    <button type="button" @click="scrollNext" aria-label="{{ __('Next') }}" class="ls-arrow">
                        <x-icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" />
                    </button>
                </div>
            </div>

            <div x-ref="slider" class="ls-slider ls-section-body">
                @foreach ($testimonials as $review)
                    <figure class="ls-quote-card">
                        <div class="ls-quote-card__top">
                            <x-rating-stars :rating="$review->rating" size="h-4 w-4" />
                            <span class="ls-quote-card__mark" aria-hidden="true">&ldquo;</span>
                        </div>
                        {{-- The real route this review was for, when known. --}}
                        @if ($review->booking?->pickup_location && $review->booking?->dropoff_location)
                            <p class="ls-quote-card__route">
                                <x-icon name="map-pin" class="h-3.5 w-3.5 shrink-0" />
                                <span class="truncate">{{ $review->booking->pickup_location }} &rarr; {{ $review->booking->dropoff_location }}</span>
                            </p>
                        @endif
                        <blockquote class="ls-quote-card__text">{{ $review->comment }}</blockquote>
                        <figcaption class="ls-quote-card__author">
                            <span class="ls-avatar">
                                @if ($review->customer?->avatar_url)
                                    <img src="{{ $review->customer->avatar_url }}" alt="{{ $review->customer->name }}" loading="lazy">
                                @else
                                    {{ strtoupper(substr($review->customer?->name ?? 'C', 0, 1)) }}
                                @endif
                            </span>
                            <span>
                                <span class="block text-sm font-bold text-luxury-white">{{ $review->customer?->name ?? __('Verified Customer') }}</span>
                                <span class="block text-xs text-luxury-muted">{{ __('Verified ride') }} &middot; {{ $review->created_at->format('M Y') }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif

<script>
    function testimonialSlider() {
        return {
            // Slider scrolling assumes LTR reading order (native touch swipe
            // works correctly in RTL too — only these desktop arrow buttons
            // are LTR-oriented).
            scrollPrev() {
                this.$refs.slider.scrollBy({ left: -360, behavior: 'smooth' });
            },
            scrollNext() {
                this.$refs.slider.scrollBy({ left: 360, behavior: 'smooth' });
            },
        };
    }
</script>
