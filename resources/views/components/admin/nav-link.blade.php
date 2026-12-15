@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'la-nav__item'.($active ? ' is-active' : '')]) }}>
    {{ $slot }}
</a>
