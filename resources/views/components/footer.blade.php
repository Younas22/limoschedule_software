@props(['navPages' => null])

@php
    $navPages ??= \App\Models\Page::where('is_active', true)->get()->keyBy('slug');
    $activeLanguages = \App\Models\Language::active();
    $currentLanguage = $activeLanguages->firstWhere('code', app()->getLocale()) ?? $activeLanguages->first();
    $activeCurrencies = \App\Models\Currency::active();
    $currentCurrency = active_currency();
    $socialLinks = [
        'facebook' => setting('facebook_url'),
        'instagram' => setting('instagram_url'),
        'twitter' => setting('twitter_url'),
        'linkedin' => setting('linkedin_url'),
        'youtube' => setting('youtube_url'),
    ];

    // Same admin-driven service list as the header's "Services" mega-menu
    // (components/header.blade.php) — a service page enabled/disabled or
    // renamed in the admin is reflected here automatically, with no
    // separate configuration to maintain.
    $footerServiceIcons = [
        'airport-transfer' => 'plane',
        'chauffeur-service' => 'user',
        'corporate-transfer' => 'briefcase',
        'city-rides' => 'car',
        'hourly-rides' => 'clock',
        'vip-transport' => 'sparkles',
    ];
    $footerServiceLinks = collect(\App\Models\Page::SERVICE_PAGES)
        ->filter(fn ($slug) => isset($navPages[$slug]))
        ->map(fn ($slug) => ['slug' => $slug, 'label' => \App\Models\Page::PAGES[$slug]]);
@endphp

{{-- Always-dark footer (theme-dark-scope) — styles in resources/css/limo-theme.css (.ls-footer*). --}}
<footer class="ls-footer theme-dark-scope">
    <div class="ls-container">
        {{-- Quick booking call-to-action strip --}}
        <div class="ls-footer__cta">
            <div>
                <p class="ls-footer__cta-title">{{ __('Ready when you are.') }} <span class="ls-accent">{{ __('Book a ride in 60 seconds.') }}</span></p>
                <p class="mt-1 text-sm">{{ __('Fixed prices, professional chauffeurs and 24/7 support.') }}</p>
            </div>
            <div class="flex flex-wrap justify-center gap-2">
                <a href="{{ route('pages.home') }}#booking-widget" class="ls-btn ls-btn--primary">
                    <x-icon name="calendar" class="h-4 w-4" />
                    {{ __('Book Now') }}
                </a>
                @if (setting('phone'))
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}" class="ls-btn ls-btn--outline">
                        <x-icon name="phone" class="h-4 w-4" />
                        {{ setting('phone') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="ls-footer__grid">
            {{-- Brand --}}
            <div class="ls-footer__brand">
                <a href="{{ route('pages.home') }}" class="inline-block">
                    @if (setting('logo_url'))
                        <img src="{{ setting('logo_url') }}" alt="{{ setting('company_name') }}">
                    @else
                        <span class="text-xl font-extrabold text-luxury-white">{{ setting('company_name', config('app.name')) }}</span>
                    @endif
                </a>
                <p class="ls-footer__about">{{ setting('tagline') ?: __('Premium chauffeur and limousine service — airport transfers, corporate travel and special events.') }}</p>

                @if (array_filter($socialLinks))
                    <div class="ls-socials">
                        @foreach ($socialLinks as $platform => $url)
                            @continue(! $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($platform) }}">
                                <x-social-icon :name="$platform" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quick links --}}
            <div>
                <p class="ls-footer__title">{{ __('Quick Links') }}</p>
                <ul class="ls-footer__links">
                    @foreach (\App\Models\Page::PAGES as $slug => $label)
                        @continue(! isset($navPages[$slug]))
                        @continue(in_array($slug, \App\Models\Page::LEGAL_PAGES, true) || in_array($slug, \App\Models\Page::SERVICE_PAGES, true))
                        <li><a href="{{ $slug === 'home' ? route('pages.home') : route('pages.show', $slug) }}">{{ __($label) }}</a></li>
                    @endforeach
                    <li><a href="{{ route('blog.index') }}">{{ __('Blog') }}</a></li>
                </ul>
            </div>

            {{-- Services --}}
            @if ($footerServiceLinks->isNotEmpty())
                <div>
                    <p class="ls-footer__title">{{ __('Services') }}</p>
                    <ul class="ls-footer__links">
                        @foreach ($footerServiceLinks as $service)
                            <li><a href="{{ route('pages.show', $service['slug']) }}">{{ __($service['label']) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Legal --}}
            <div>
                <p class="ls-footer__title">{{ __('Legal') }}</p>
                <ul class="ls-footer__links">
                    @foreach (\App\Models\Page::LEGAL_PAGES as $slug)
                        @continue(! isset($navPages[$slug]))
                        <li><a href="{{ route('pages.show', $slug) }}">{{ __(\App\Models\Page::PAGES[$slug]) }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <p class="ls-footer__title">{{ __('Contact') }}</p>
                <div class="ls-footer__contact">
                    @if (setting('address'))
                        @if (setting('google_maps_embed_url'))
                            <a href="{{ setting('google_maps_embed_url') }}" target="_blank" rel="noopener">
                        @else
                            <div>
                        @endif
                            <span class="ls-footer__contact-icon"><x-icon name="map-pin" class="h-4 w-4" /></span>
                            <span class="pt-2">{{ setting('address') }}</span>
                        @if (setting('google_maps_embed_url'))
                            </a>
                        @else
                            </div>
                        @endif
                    @endif
                    @if (setting('phone'))
                        <a href="tel:{{ setting('phone') }}">
                            <span class="ls-footer__contact-icon"><x-icon name="phone" class="h-4 w-4" /></span>
                            <span class="min-w-0 truncate pt-2">{{ setting('phone') }}</span>
                        </a>
                    @endif
                    @if (setting('whatsapp'))
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', setting('whatsapp')) }}?text={{ rawurlencode(__("Hi! I'd like to inquire about booking a ride.")) }}" target="_blank" rel="noopener">
                            <span class="ls-footer__contact-icon ls-footer__contact-icon--wa"><x-whatsapp-icon class="h-4 w-4" /></span>
                            <span class="min-w-0 truncate pt-2">{{ setting('whatsapp') }}</span>
                        </a>
                    @endif
                    @if (setting('email'))
                        <a href="mailto:{{ setting('email') }}">
                            <span class="ls-footer__contact-icon"><x-icon name="mail" class="h-4 w-4" /></span>
                            <span class="min-w-0 truncate pt-2">{{ setting('email') }}</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="ls-footer__bottom">
            <p>&copy; {{ now()->year }} {{ setting('company_name', config('app.name')) }}. {{ __('All rights reserved.') }}</p>
            <p>{{ __('Powered by') }} <a href="https://limoschedule.com/" target="_blank" rel="noopener">LimoSchedule</a></p>
            <div class="flex flex-wrap items-center justify-center gap-2">
                @if ($currentCurrency && $activeCurrencies->count() > 1)
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" @click="open = !open" @click.outside="open = false" class="ls-footer__switch">
                            <span class="fi fi-{{ $currentCurrency->flag_country_code }} rounded-sm"></span>
                            <span class="font-semibold">{{ $currentCurrency->symbol }}</span> {{ $currentCurrency->code }}
                        </button>
                        <div x-show="open" x-cloak x-transition class="ls-dropdown bottom-full mb-2 !mt-0 !w-44">
                            @foreach ($activeCurrencies as $currencyOption)
                                <form method="POST" action="{{ route('currency.switch', $currencyOption->code) }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-3.5 py-2.5 text-start text-xs hover:bg-luxury-graphite {{ $currencyOption->code === $currentCurrency->code ? 'text-luxury-gold' : 'text-luxury-muted' }}">
                                        <span class="fi fi-{{ $currencyOption->flag_country_code }} shrink-0 rounded-sm"></span>
                                        {{ $currencyOption->symbol }} {{ $currencyOption->code }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($currentLanguage && $activeLanguages->count() > 1)
                    <div x-data="{ open: false }" class="relative">
                        <button type="button" @click="open = !open" @click.outside="open = false" class="ls-footer__switch">
                            @if ($currentLanguage->flag_url)
                                <img src="{{ $currentLanguage->flag_url }}" alt="" class="h-3.5 w-3.5 shrink-0 rounded-sm object-cover">
                            @elseif ($currentLanguage->flag_country_code)
                                <span class="fi fi-{{ $currentLanguage->flag_country_code }}"></span>
                            @endif
                            {{ $currentLanguage->native_name }}
                        </button>
                        <div x-show="open" x-cloak x-transition class="ls-dropdown bottom-full mb-2 !mt-0 !w-44">
                            @foreach ($activeLanguages as $language)
                                <form method="POST" action="{{ route('locale.switch', $language->code) }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 px-3.5 py-2.5 text-start text-xs hover:bg-luxury-graphite {{ $language->code === $currentLanguage->code ? 'text-luxury-gold' : 'text-luxury-muted' }}">
                                        @if ($language->flag_url)
                                            <img src="{{ $language->flag_url }}" alt="" class="h-3.5 w-3.5 shrink-0 rounded-sm object-cover">
                                        @elseif ($language->flag_country_code)
                                            <span class="fi fi-{{ $language->flag_country_code }}"></span>
                                        @endif
                                        {{ $language->native_name }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</footer>
