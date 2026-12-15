@props(['eyebrow' => null, 'heading' => null, 'subheading' => null, 'align' => 'center'])

@php
    // Shared section heading for the public site: small gold eyebrow, a big
    // heading whose last word gets the brand accent color, and an optional
    // lead paragraph. Styles: resources/css/limo-theme.css (.ls-section-head).
    $translated = $heading ? __($heading) : null;
    $words = $translated ? preg_split('/\s+/', trim($translated)) : [];
    $last = count($words) > 1 ? array_pop($words) : null;
    $lead = implode(' ', $words);
@endphp

<div {{ $attributes->merge(['class' => $align === 'start' ? 'ls-section-head ls-section-head--start' : 'ls-section-head']) }}>
    @if ($eyebrow)
        <p class="ls-eyebrow">{{ __($eyebrow) }}</p>
    @endif
    @if ($translated)
        <h2 class="ls-h2">{{ $lead }}@if ($last) <span class="ls-accent">{{ $last }}</span>@endif</h2>
    @endif
    @if ($subheading)
        <p class="ls-lead">{{ __($subheading) }}</p>
    @endif
</div>
