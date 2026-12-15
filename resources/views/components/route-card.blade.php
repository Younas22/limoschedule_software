@props(['route'])

@php
    $waNumber = setting('whatsapp');
    $waDigits = $waNumber ? preg_replace('/\D+/', '', $waNumber) : null;

    $waLines = [
        __('Hi! I found this route on your website (Popular Routes) and would like to book it:'),
        '',
        __('From').': '.$route->pickup,
        __('To').': '.$route->dropoff,
    ];

    if ($route->distance) {
        $waLines[] = __('Distance').': '.rtrim(rtrim(number_format((float) $route->distance, 1), '0'), '.').' '.$route->distance_unit;
    }

    if ($route->estimated_price) {
        $waLines[] = $route->has_discount
            ? __('Estimated Price').': '.currency($route->estimated_price).' ('.__('discounted from').' '.currency($route->original_price).')'
            : __('Estimated Price').': '.currency($route->estimated_price);
    }

    $waLines[] = '';
    $waLines[] = __('Please confirm availability.');

    $waMessage = implode("\n", $waLines);

    // Popular Routes always books straight via WhatsApp, regardless of the
    // site's manual/website booking mode — these are quick, pre-priced
    // routes best confirmed by chat. No WhatsApp number configured falls
    // back to jumping to the booking widget with pickup/dropoff prefilled.
    $bookHref = $waDigits ? "https://wa.me/{$waDigits}?text=".rawurlencode($waMessage) : '#booking-widget';
@endphp

{{-- Editorial, photo-led card — big image, then plain typography, no
     border/box around it (the grid's own gap is the only separation) and no
     separate button: the whole card is one clickable link, same as the
     reference layout, just in this site's dark/gold palette instead of the
     reference's white one. --}}
<a href="{{ $bookHref }}"
    @if ($waDigits) target="_blank" rel="noopener" @else @click="window.dispatchEvent(new CustomEvent('select-route', { detail: { pickup: {{ \Illuminate\Support\Js::from($route->pickup) }}, dropoff: {{ \Illuminate\Support\Js::from($route->dropoff) }} } }))" @endif
    {{ $attributes->merge(['class' => 'ls-route group']) }}>
    @if ($route->image_url)
        <img src="{{ $route->image_url }}" alt="{{ $route->pickup }} → {{ $route->dropoff }}" loading="lazy"
            class="{{ $route->hover_image_url ? 'group-hover:opacity-0' : '' }}">
        @if ($route->hover_image_url)
            <img src="{{ $route->hover_image_url }}" alt="" loading="lazy" class="opacity-0 group-hover:opacity-100">
        @endif
    @endif

    @if ($route->has_discount && $route->original_price > 0)
        <span class="ls-route__discount">-{{ round((1 - $route->estimated_price / $route->original_price) * 100) }}%</span>
    @endif

    <div class="ls-route__body">
        <div class="min-w-0">
            <p class="ls-route__path">{{ $route->pickup }} <span>&rarr;</span> {{ $route->dropoff }}</p>
            <p class="ls-route__meta">
                @if ($route->distance)
                    <span>{{ rtrim(rtrim(number_format((float) $route->distance, 1), '0'), '.') }} {{ $route->distance_unit }}</span>
                @endif
                @if ($route->estimated_price)
                    @if ($route->has_discount)
                        <span class="ls-route__old">{{ currency($route->original_price) }}</span>
                    @endif
                    <span class="ls-route__price">{{ __('From') }} {{ currency($route->estimated_price) }}</span>
                @endif
            </p>
        </div>
        <span class="ls-route__cta" aria-hidden="true"><x-icon name="chevron-right" class="h-4 w-4" /></span>
    </div>
</a>
