@props(['name', 'checked' => false, 'label' => null, 'description' => null])

<label class="la-toggle">
    <span class="min-w-0">
        @if ($label)
            <span class="block text-sm font-bold text-luxury-white">{{ $label }}</span>
        @endif
        @if ($description)
            <span class="mt-1 block text-xs text-luxury-muted">{{ $description }}</span>
        @endif
    </span>

    <span class="relative inline-flex shrink-0 items-center">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" name="{{ $name }}" value="1" @checked($checked)
            {{ $attributes->merge(['class' => 'sr-only']) }}>
        <span class="la-toggle__track" aria-hidden="true"></span>
    </span>
</label>
