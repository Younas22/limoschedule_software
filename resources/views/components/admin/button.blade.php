@props(['type' => 'submit', 'variant' => 'primary'])

@php
    // Styles: resources/css/limo-admin.css (.la-btn--*).
    $variants = [
        'primary' => 'la-btn--primary',
        'secondary' => 'la-btn--secondary',
        'ghost' => 'la-btn--ghost',
        'danger' => 'la-btn--danger',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge([
    'class' => 'la-btn '.($variants[$variant] ?? $variants['primary']),
]) }}>
    {{ $slot }}
</button>
