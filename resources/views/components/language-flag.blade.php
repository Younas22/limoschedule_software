@props(['language'])

<span {{ $attributes->class(['lsw-flag']) }} aria-hidden="true">
    @if ($language->flag_url)
        <img src="{{ $language->flag_url }}" alt="">
    @elseif ($language->flag_country_code)
        <span class="fi fi-{{ $language->flag_country_code }}"></span>
    @else
        {{ $language->code }}
    @endif
</span>
