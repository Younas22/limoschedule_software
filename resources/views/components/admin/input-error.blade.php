@props(['messages'])

@if ($messages)
    <p {{ $attributes->merge(['class' => 'la-error']) }}>
        {{ (is_array($messages) || $messages instanceof \Illuminate\Support\Collection) ? $messages[0] : $messages }}
    </p>
@endif
