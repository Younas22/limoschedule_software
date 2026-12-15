@php $routeType = $routeType ?? null; @endphp

<div class="la-card la-section space-y-5">
    <div>
        <x-admin.input-label for="name" :value="__('Route Type Name')" />
        <x-admin.text-input id="name" name="name" type="text" value="{{ old('name', $routeType?->name) }}" :placeholder="__('e.g. Airport Route')" required autofocus />
        <x-admin.input-error :messages="$errors->get('name')" />
    </div>

    <div>
        <x-admin.input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" rows="3" placeholder="{{ __('Optional short description') }}"
            class="la-input">{{ old('description', $routeType?->description) }}</textarea>
        <x-admin.input-error :messages="$errors->get('description')" />
    </div>
</div>
