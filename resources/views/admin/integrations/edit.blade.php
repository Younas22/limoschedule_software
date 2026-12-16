<x-admin.layouts.app :title="__('Integrations')">
    <div class="mb-6">
        <h2 class="la-pagehead__title">{{ __('Integrations') }}</h2>
        <p class="mt-1 text-sm text-luxury-muted">{{ __('Third-party API keys used across the site.') }}</p>
    </div>

    <div class="max-w-2xl space-y-6" x-data="googleMapsKeyForm(@js($googleMapsKeyMasked), '{{ route('admin.integrations.google-maps.test') }}')">
        <div class="la-card la-section space-y-5">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-luxury-white">{{ __('Google Maps API Key') }}</h3>
                @if ($googleMapsKeySet)
                    <span class="rounded-full bg-emerald-500/10 px-2.5 py-1 text-[11px] font-medium text-emerald-400">{{ __('Configured') }}</span>
                @else
                    <span class="rounded-full bg-luxury-slate px-2.5 py-1 text-[11px] font-medium text-luxury-muted">{{ __('Not set') }}</span>
                @endif
            </div>
            <p class="text-xs text-luxury-muted">
                {{ __('GOOGLE_MAPS_API_KEY — used for Places Autocomplete, Distance Matrix, Geocoding, and the live dispatch map. Saving here writes directly to the .env file on the server.') }}
            </p>
            <p class="text-xs text-luxury-muted">
                {{ __('Don\'t have a key yet?') }}
                <a href="https://console.cloud.google.com/google/maps-apis/credentials" target="_blank" rel="noopener noreferrer" class="text-luxury-gold underline hover:no-underline">
                    {{ __('Get an API key from Google Cloud Console') }}
                </a>
            </p>

            <form @submit.prevent="save('{{ route('admin.integrations.google-maps.update') }}')">
                <x-admin.input-label for="google_maps_api_key" value="{{ __('API Key') }}" />
                <div class="flex items-center gap-2">
                    <input :type="reveal ? 'text' : 'password'" id="google_maps_api_key" name="google_maps_api_key"
                        x-model="key" autocomplete="off" :disabled="saving"
                        placeholder="{{ $googleMapsKeyMasked ?: 'AIza...' }}"
                        class="w-full rounded-lg border border-luxury-border bg-luxury-charcoal px-4 py-3 text-sm text-luxury-white placeholder:text-luxury-muted focus:border-luxury-gold focus:outline-none focus:ring-1 focus:ring-luxury-gold transition disabled:opacity-60">
                    <button type="button" @click="reveal = !reveal" class="shrink-0 rounded-lg border border-luxury-border px-3 py-3 text-xs text-luxury-muted hover:text-luxury-gold">
                        <span x-text="reveal ? '{{ __('Hide') }}' : '{{ __('Show') }}'"></span>
                    </button>
                </div>
                <p class="mt-1 text-xs text-luxury-muted">{{ __('Leave blank to keep the currently saved key — only used to test or save a new one.') }}</p>
                @error('google_maps_api_key')
                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                @enderror

                <template x-if="testResult">
                    <p class="mt-3 text-xs" :class="testResult.ok ? 'text-emerald-400' : 'text-red-400'" x-text="testResult.message"></p>
                </template>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <x-admin.button type="button" variant="secondary" @click="test()" x-bind:disabled="testing">
                        <span x-show="!testing">{{ __('Test Connection') }}</span>
                        <span x-show="testing" x-cloak>{{ __('Testing…') }}</span>
                    </x-admin.button>
                    <x-admin.button type="submit" variant="primary">
                        <span x-show="!saving">{{ __('Save to .env') }}</span>
                        <span x-show="saving" x-cloak>{{ __('Saving…') }}</span>
                    </x-admin.button>
                </div>
            </form>
        </div>
    </div>

    {{-- Flight tracking (AeroDataBox) --}}
    <div class="mt-6 max-w-2xl" x-data="flightKeyForm('{{ route('admin.integrations.aerodatabox.test') }}', @js($flightProvider))">
        <form method="POST" action="{{ route('admin.integrations.aerodatabox.update') }}" class="la-card la-section space-y-5">
            @csrf
            @method('PUT')
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-semibold text-luxury-white">{{ __('Flight Tracking — AeroDataBox') }}</h3>
                @if ($flightKeySet)
                    <span class="rounded-full bg-emerald-500/10 px-2.5 py-1 text-[11px] font-medium text-emerald-400">{{ __('Configured') }}</span>
                @else
                    <span class="rounded-full bg-luxury-slate px-2.5 py-1 text-[11px] font-medium text-luxury-muted">{{ __('Not set') }}</span>
                @endif
            </div>
            <p class="text-xs text-luxury-muted">
                {{ __('Live arrival status for airport pickups: delays, landing time, terminal, gate and baggage belt. It shows on the booking page for admins, the driver and the customer. The free AeroDataBox plan is enough to start — each flight is checked at most about once an hour, and only close to the pickup.') }}
            </p>
            <p class="text-xs text-luxury-muted">
                <a href="https://aerodatabox.com/pricing" target="_blank" rel="noopener noreferrer" class="text-luxury-gold underline hover:no-underline">{{ __('Get a free AeroDataBox key') }}</a>
                — {{ __('RapidAPI has a free BASIC plan; a key from aerodatabox.com itself needs a plan (from $19/month) or ADS-B credits.') }}
            </p>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-admin.input-label for="aerodatabox_provider" value="{{ __('Subscribed through') }}" />
                    <select id="aerodatabox_provider" name="aerodatabox_provider" x-model="provider" class="la-input">
                        <option value="rapidapi">RapidAPI</option>
                        <option value="apimarket">API.Market</option>
                        <option value="direct">{{ __('AeroDataBox.com (direct)') }}</option>
                    </select>
                </div>
                <div>
                    <x-admin.input-label for="aerodatabox_api_key" value="{{ __('API Key') }}" />
                    <x-admin.text-input id="aerodatabox_api_key" name="aerodatabox_api_key" type="password" x-model="key" autocomplete="off"
                        placeholder="{{ $flightKeyMasked ?: __('Paste your key') }}" />
                    <p class="mt-1 text-xs text-luxury-muted">{{ __('Leave blank to keep the saved key.') }}</p>
                </div>
            </div>

            <div x-show="provider === 'direct'" x-cloak class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-admin.input-label for="aerodatabox_base_url" value="{{ __('API base URL') }}" />
                    <x-admin.text-input id="aerodatabox_base_url" name="aerodatabox_base_url" type="url" value="{{ old('aerodatabox_base_url', $flightBaseUrl) }}" placeholder="https://api.aerodatabox.com" />
                </div>
                <div>
                    <x-admin.input-label for="aerodatabox_auth_header" value="{{ __('Key header name') }}" />
                    <x-admin.text-input id="aerodatabox_auth_header" name="aerodatabox_auth_header" type="text" value="{{ old('aerodatabox_auth_header', $flightAuthHeader) }}" placeholder="X-Api-Key" />
                </div>
                <p class="text-xs text-luxury-muted sm:col-span-2">{{ __('Leave both blank — the standard AeroDataBox gateway is used. Only fill them in if AeroDataBox tells you to use a different one.') }}</p>
            </div>

            @foreach (['aerodatabox_api_key', 'aerodatabox_provider', 'aerodatabox_base_url', 'aerodatabox_auth_header'] as $field)
                <x-admin.input-error :messages="$errors->get($field)" />
            @endforeach

            <template x-if="result">
                <p class="text-xs" :class="result.ok ? 'text-emerald-400' : 'text-red-400'" x-text="result.message"></p>
            </template>

            <div class="flex flex-wrap items-center gap-3">
                <x-admin.button type="button" variant="secondary" @click="test()" x-bind:disabled="testing">
                    <span x-show="!testing">{{ __('Test Connection') }}</span>
                    <span x-show="testing" x-cloak>{{ __('Testing…') }}</span>
                </x-admin.button>
                <x-admin.button type="submit" variant="primary">{{ __('Save') }}</x-admin.button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function flightKeyForm(testUrl, provider) {
                return {
                    key: '',
                    provider: provider || 'rapidapi',
                    testing: false,
                    result: null,

                    async test() {
                        this.testing = true;
                        this.result = null;

                        try {
                            const response = await fetch(testUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({ key: this.key, provider: this.provider }),
                            });

                            this.result = await response.json();
                        } catch (e) {
                            this.result = { ok: false, message: @js(__('Test request failed. Please check your connection and try again.')) };
                        } finally {
                            this.testing = false;
                        }
                    },
                };
            }

            function googleMapsKeyForm(maskedKey, testUrl) {
                return {
                    key: '',
                    reveal: false,
                    testing: false,
                    saving: false,
                    testResult: null,

                    async test() {
                        const value = this.key || maskedKey;
                        if (! value) {
                            this.testResult = { ok: false, message: @js(__('Enter an API key first.')) };
                            return;
                        }

                        this.testing = true;
                        this.testResult = null;

                        try {
                            const response = await fetch(testUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: JSON.stringify({ key: this.key || maskedKey }),
                            });

                            this.testResult = await response.json();
                        } catch (e) {
                            this.testResult = { ok: false, message: @js(__('Test request failed. Please check your connection and try again.')) };
                        } finally {
                            this.testing = false;
                        }
                    },

                    async save(url) {
                        if (! this.key) {
                            this.testResult = { ok: false, message: @js(__('Enter the new key you want to save.')) };
                            return;
                        }

                        this.saving = true;

                        try {
                            const formData = new FormData();
                            formData.append('_method', 'PUT');
                            formData.append('google_maps_api_key', this.key);

                            const response = await fetch(url, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'text/html',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                },
                                body: formData,
                            });

                            if (response.redirected || response.ok) {
                                window.location.reload();
                                return;
                            }

                            this.testResult = { ok: false, message: @js(__('Save failed. Please try again.')) };
                        } catch (e) {
                            this.testResult = { ok: false, message: @js(__('Save request failed. Please check your connection and try again.')) };
                        } finally {
                            this.saving = false;
                        }
                    },
                };
            }
        </script>
    @endpush
</x-admin.layouts.app>
