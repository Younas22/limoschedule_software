@php $model = $model ?? null; @endphp

<div class="la-card la-section space-y-5">
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-admin.input-label for="city_id" value="{{ __('City') }}" />
            <select id="city_id" name="city_id" required
                class="la-input">
                <option value="">{{ __('Select a city') }}</option>
                @foreach ($cities->groupBy(fn ($city) => $city->country->name) as $countryName => $countryCities)
                    <optgroup label="{{ $countryName }}">
                        @foreach ($countryCities as $city)
                            <option value="{{ $city->id }}" @selected(old('city_id', $model?->city_id) == $city->id)>{{ $city->name }} ({{ $city->state->name }})</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <x-admin.input-error :messages="$errors->get('city_id')" />
        </div>

        <div>
            <x-admin.input-label for="name" value="{{ __('Airport Name') }}" />
            <x-admin.text-input id="name" name="name" type="text" value="{{ old('name', $model?->name) }}" placeholder="{{ __('e.g. Los Angeles International Airport') }}" required autofocus />
            <x-admin.input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-admin.input-label for="code" value="{{ __('IATA Code') }}" />
            <x-admin.text-input id="code" name="code" type="text" value="{{ old('code', $model?->code) }}" placeholder="{{ __('e.g. LAX') }}" maxlength="10" class="uppercase" />
            <x-admin.input-error :messages="$errors->get('code')" />
        </div>
    </div>

    <x-admin.google-fields :model="$model" />
</div>
