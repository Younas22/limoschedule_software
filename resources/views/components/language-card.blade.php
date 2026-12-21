@props(['language', 'active' => false])

<x-language-flag :language="$language" class="lsw-flag--lg" />
<span class="lsw-card__text">
    <span class="lsw-card__native" dir="{{ $language->direction ?? 'ltr' }}">{{ $language->native_name ?: $language->name }}</span>
    <span class="lsw-card__name">{{ $language->name }}</span>
</span>
@if ($active)
    <svg class="lsw-card__check" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
    </svg>
@else
    <span class="lsw-card__code">{{ $language->code }}</span>
@endif
