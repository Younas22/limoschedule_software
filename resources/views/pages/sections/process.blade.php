@props(['section'])

<section class="ls-section ls-section--alt">
    <div class="ls-container">
        {{-- This section's admin "subheading" is a short label above the heading. --}}
        <x-section-head :eyebrow="$section->subheading ?: __('How it works')" :heading="$section->heading" />

        <div class="ls-section-body ls-steps">
            @foreach ($section->process_steps as $index => $step)
                <div class="ls-step-card">
                    <span class="ls-step-card__num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="ls-icon-badge"><x-icon :name="$step['icon'] ?? 'star'" class="h-5 w-5" /></span>
                    @if (! empty($step['title']))
                        <p class="ls-step-card__title">{{ __($step['title']) }}</p>
                    @endif
                    @if (! empty($step['description']))
                        <p class="ls-step-card__text">{{ __($step['description']) }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
