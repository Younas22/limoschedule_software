@props(['value'])

<label {{ $attributes->merge(['class' => 'la-label']) }}>
    {{ $value ?? $slot }}
</label>
