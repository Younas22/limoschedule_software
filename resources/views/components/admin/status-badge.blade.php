@props(['active'])

<span {{ $attributes->merge(['class' => 'la-badge '.($active ? 'la-badge--green' : 'la-badge--red')]) }}>
    {{ $active ? __('Active') : __('Disabled') }}
</span>
