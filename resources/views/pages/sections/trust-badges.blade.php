@props(['section'])

@php $badges = $section->trust_badge_items; @endphp

{{-- Compact wrapping row of pills (admin-entered only), visually distinct
     from the "items" card grid when both appear on one page. --}}
@if (! empty($badges))
    <section class="ls-section !py-12">
        <div class="ls-container">
            @if ($section->heading || $section->subheading)
                <x-section-head :heading="$section->heading" :subheading="$section->subheading" class="mb-8" />
            @endif

            <div class="ls-badges">
                @foreach ($badges as $badge)
                    @php $tag = ! empty($badge['link']) ? 'a' : 'div'; @endphp
                    <{{ $tag }} class="ls-badge"
                        @if (! empty($badge['link'])) href="{{ str_starts_with($badge['link'], 'http') ? $badge['link'] : url($badge['link']) }}" @endif>
                        <span class="ls-icon-badge"><x-icon :name="$badge['icon'] ?? 'shield'" class="h-4 w-4" /></span>
                        <span class="text-start">
                            <span class="block text-sm font-bold leading-tight text-luxury-white">{{ __($badge['title']) }}</span>
                            @if (! empty($badge['description']))
                                <span class="block text-xs leading-tight text-luxury-muted">{{ __($badge['description']) }}</span>
                            @endif
                        </span>
                    </{{ $tag }}>
                @endforeach
            </div>
        </div>
    </section>
@endif
