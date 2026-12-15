@props(['section', 'page' => null])

@php
    // Service pages get a compact banner (background capped to its actual
    // 1900×575 max size — see PageSectionController's upload validation)
    // instead of the homepage's full-screen cinematic hero. Passing $page
    // in from pages/show.blade.php is what lets this one shared partial
    // tell the two apart.
    $isCompactBanner = $page && in_array($page->slug, \App\Models\Page::SERVICE_PAGES, true);

    // Book Now / Call Now / phone number / the Pricing modal / any custom
    // link an admin has added — each with its own desktop/mobile
    // visibility for the hero (this section) and, separately, for the top
    // navbar (see components/header.blade.php, which reads this same list
    // off the home page's hero). See PageSection::getHeroButtonsAttribute()
    // for the legacy-column fallback used until this section is re-saved.
    $heroButtons = collect($section->hero_buttons)->filter(function ($button) {
        if (! ($button['hero_show_desktop'] ?? true) && ! ($button['hero_show_mobile'] ?? true)) {
            return false;
        }

        if (in_array($button['kind'] ?? null, ['call_now', 'phone_number'], true)) {
            return filled(setting('phone'));
        }

        if (in_array($button['kind'] ?? null, ['book_now', 'custom'], true)) {
            return filled($button['url'] ?? null);
        }

        return true;
    })->map(fn ($button) => array_merge($button, [
        'show_desktop' => $button['hero_show_desktop'] ?? true,
        'show_mobile' => $button['hero_show_mobile'] ?? true,
    ]))->values();
@endphp

@php
    // Highlight the second half of the heading in the brand accent color —
    // split at the first comma ("Premium Chauffeur Service, Wherever You
    // Need to Go"), otherwise the last two words. Translated first, then
    // split, so it works in every language.
    $heroHeading = $section->heading ? __($section->heading) : null;
    $heroLead = $heroHeading;
    $heroAccent = null;
    if ($heroHeading) {
        if (str_contains($heroHeading, ',')) {
            [$heroLead, $heroAccent] = array_map('trim', explode(',', $heroHeading, 2));
            $heroLead .= ',';
        } else {
            $heroWords = preg_split('/\s+/', trim($heroHeading));
            if (count($heroWords) > 3) {
                $heroAccent = implode(' ', array_splice($heroWords, -2));
                $heroLead = implode(' ', $heroWords);
            }
        }
    }
    $showBookingWidget = booking_setting('website_booking_enabled') && booking_setting('guest_booking_enabled');
@endphp

@if ($isCompactBanner)
    {{-- Service pages: compact photo banner + the booking card overlapping
         its lower edge. Styling lives in resources/css/limo-theme.css. --}}
    <div class="ls-banner-wrap">
        <section class="ls-banner theme-dark-scope">
            <div class="ls-hero__media">
                @if ($section->image_url)
                    <img src="{{ $section->image_url }}" alt="">
                @endif
            </div>

            <div class="ls-container ls-container--narrow">
                @if ($section->eyebrow)
                    <p class="ls-hero__badge animate-fade-up">{{ __($section->eyebrow) }}</p>
                @endif

                @if ($heroHeading)
                    <h1 class="ls-hero__title animate-fade-up">
                        {{ $heroLead }}@if ($heroAccent) <span class="ls-accent">{{ $heroAccent }}</span>@endif
                    </h1>
                @endif

                @if ($section->subheading)
                    <p class="ls-hero__lead animate-fade-up delay-1">{{ __($section->subheading) }}</p>
                @endif

                @if ($heroButtons->isNotEmpty())
                    <div class="ls-hero__actions animate-fade-up delay-2">
                        @foreach ($heroButtons as $button)
                            <x-hero-button :button="$button" size="compact" />
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        @if ($showBookingWidget)
            <div class="ls-container">
                <div class="ls-banner__widget">
                    <x-booking-search-box />
                </div>
            </div>
        @endif
    </div>
@else
    @php
        $heroRating = \App\Models\Review::approved()->avg('rating');
        $heroReviews = \App\Models\Review::approved()->count();
        $heroVehicles = \App\Models\Vehicle::active()->count();
    @endphp

    {{-- Home hero: split layout — headline + actions + trust numbers on the
         left, the booking card on the right (stacked on mobile). --}}
    <section class="ls-hero theme-dark-scope">
        <div class="ls-hero__media">
            @if ($section->video_url)
                <video class="animate-ken-burns" autoplay muted loop playsinline
                    @if ($section->image_url) poster="{{ $section->image_url }}" @endif>
                    <source src="{{ $section->video_url }}" type="video/mp4">
                </video>
            @elseif ($section->image_url)
                <img src="{{ $section->image_url }}" alt="" class="animate-ken-burns">
            @endif
        </div>
        <div class="ls-hero__glow" aria-hidden="true"></div>

        <div class="ls-container w-full">
            <div class="ls-hero__grid {{ $showBookingWidget ? '' : 'ls-hero__grid--solo' }}">
                <div class="ls-hero__copy">
                    @if ($section->eyebrow)
                        <p class="ls-hero__badge animate-fade-up">
                            <span class="ls-hero__badge-dot">{{ __('New') }}</span>
                            {{ __($section->eyebrow) }}
                        </p>
                    @endif

                    @if ($heroHeading)
                        <h1 class="ls-hero__title animate-fade-up">
                            {{ $heroLead }}@if ($heroAccent) <span class="ls-accent">{{ $heroAccent }}</span>@endif
                        </h1>
                    @endif

                    @if ($section->subheading)
                        <p class="ls-hero__lead animate-fade-up delay-1">{{ __($section->subheading) }}</p>
                    @endif

                    @if ($section->differentiator)
                        <p class="ls-hero__note animate-fade-up delay-1">
                            <x-icon name="check-circle" class="h-4 w-4" />
                            {{ __($section->differentiator) }}
                        </p>
                    @endif

                    @if ($heroButtons->isNotEmpty())
                        <div class="ls-hero__actions animate-fade-up delay-2">
                            @foreach ($heroButtons as $button)
                                <x-hero-button :button="$button" size="full" />
                            @endforeach
                        </div>
                    @endif

                    <div class="ls-hero__trust animate-fade-up delay-3">
                        <div class="ls-hero__trust-item">
                            <strong>{{ number_format($heroRating ?: 5, 1) }}<span class="ls-accent">&#9733;</span></strong>
                            <span>{{ $heroReviews > 0 ? __(':count reviews', ['count' => $heroReviews]) : __('Customer rating') }}</span>
                        </div>
                        <div class="ls-hero__trust-item">
                            <strong>24/7</strong>
                            <span>{{ __('Support & booking') }}</span>
                        </div>
                        <div class="ls-hero__trust-item">
                            <strong>{{ $heroVehicles > 0 ? $heroVehicles.'+' : __('Fixed') }}</strong>
                            <span>{{ $heroVehicles > 0 ? __('Premium vehicles') : __('Upfront prices') }}</span>
                        </div>
                    </div>
                </div>

                @if ($showBookingWidget)
                    <div class="ls-hero__booking animate-fade-up delay-2">
                        <x-booking-search-box />
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
