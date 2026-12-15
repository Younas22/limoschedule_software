@props(['disabled' => false])

@if ($attributes->get('type') === 'password')
    {{-- Password field with a show/hide eye — styles: limo-admin.css (.la-password) --}}
    <div class="la-password" x-data="{ show: false }">
        <input {{ $disabled ? 'disabled' : '' }} x-bind:type="show ? 'text' : 'password'" {!! $attributes->merge(['class' => 'la-input']) !!}>
        <button type="button" class="la-password__toggle" x-on:click="show = ! show"
            x-bind:aria-label="show ? @js(__('Hide password')) : @js(__('Show password'))"
            x-bind:aria-pressed="show.toString()" tabindex="-1">
            <x-icon name="eye" class="h-5 w-5" x-show="! show" />
            <x-icon name="eye-off" class="h-5 w-5" x-show="show" x-cloak />
        </button>
    </div>
@else
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'la-input']) !!}>
@endif
