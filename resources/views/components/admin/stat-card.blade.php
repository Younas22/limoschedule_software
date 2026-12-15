@props(['label', 'value', 'trend' => null, 'href' => null, 'tone' => null])

@php $tag = $href ? 'a' : 'div'; @endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'la-stat'.($tone ? ' la-stat--'.$tone : '')]) }}>
    <div class="min-w-0">
        <p class="la-stat__label">{{ $label }}</p>
        <p class="la-stat__value">{{ $value }}</p>
        @if ($trend)
            <p class="la-stat__hint">{{ $trend }}</p>
        @endif
    </div>
    <span class="la-stat__icon">{{ $slot }}</span>
</{{ $tag }}>
