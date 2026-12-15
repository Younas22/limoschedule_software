@php
    $isAirport = str_contains($area->name, 'Airport');
    $pageHeading = $isAirport
        ? __('Taxi to :area', ['area' => $area->name])
        : __('Taxi Service in :area', ['area' => $area->name]);
    $pageTitle = $area->meta_title ?: $pageHeading;
    $metaDescription = $area->meta_description
        ?: ($area->description
            ? __($area->description)
            : __('Reliable taxi service in :area — airport transfers, city rides, and fixed, upfront pricing.', ['area' => $area->name]));
    $breadcrumbItems = [
        ['label' => __('Home'), 'url' => route('pages.home')],
        ['label' => __('Areas'), 'url' => route('pages.show', 'areas')],
        ['label' => $area->name, 'url' => null],
    ];
@endphp

<x-layouts.public
    :title="$pageTitle"
    :description="$metaDescription"
    current-slug="areas"
    :og-image="$area->og_image_url"
    :canonical-override="$area->canonical_override"
    :robots-index="$area->robots_index"
    :robots-follow="$area->robots_follow"
>
    <x-page-header :title="$pageHeading" :subtitle="$metaDescription" :items="$breadcrumbItems">
        <div class="mt-7 flex flex-wrap gap-3">
            <a href="{{ route('pages.home').'#booking-widget' }}" class="ls-btn ls-btn--primary ls-btn--lg">
                <x-icon name="calendar" class="h-4 w-4" />
                {{ __('Book Now') }}
            </a>
            @if (setting('phone'))
                <a href="tel:{{ setting('phone') }}" class="ls-btn ls-btn--glass ls-btn--lg">
                    <x-icon name="phone" class="h-4 w-4" />
                    {{ __('Call Now') }}
                </a>
            @endif
        </div>
    </x-page-header>

    {{-- Fleet — same live fleet showcase (filters, search, slider) used on the homepage --}}
    @include('pages.sections.fleet', ['section' => new \App\Models\PageSection([
        'type' => 'fleet',
        'heading' => __('Our Vehicle'),
        'subheading' => $isAirport
            ? __('The vehicle we\'ll send for your :area transfer.', ['area' => $area->name])
            : __('The vehicle we\'ll send for your ride in :area.', ['area' => $area->name]),
        'content' => ['limit' => 12],
    ])])

    {{-- Nearby areas --}}
    @if ($nearbyAreas->isNotEmpty())
        <section class="ls-section ls-section--alt">
            <div class="ls-container ls-container--narrow">
                <x-section-head :eyebrow="__('Coverage')" :heading="__('Also Serving Nearby')" />
                <div class="ls-section-body ls-areas">
                    @foreach ($nearbyAreas as $nearby)
                        <a href="{{ route('areas.show', $nearby) }}" class="ls-area">
                            <span class="ls-area__icon"><x-icon name="map-pin" class="h-4 w-4" /></span>
                            <span class="ls-area__name">{{ $nearby->name }}</span>
                            <x-icon name="chevron-right" class="ls-area__arrow h-4 w-4" />
                        </a>
                    @endforeach
                </div>
                <div class="mt-8 text-center">
                    <a href="{{ route('pages.show', 'areas') }}" class="ls-btn ls-btn--outline">{{ __('View All Areas') }}</a>
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="ls-section">
        <div class="ls-container ls-container--narrow">
            <div class="ls-cta-card theme-dark-scope">
                <h2 class="ls-cta-card__title">{{ __('Ready to') }} <span class="ls-accent">{{ __('Book?') }}</span></h2>
                <p class="ls-cta-card__text">
                    {{ $isAirport ? __('Reserve your fixed-price transfer to :area in minutes.', ['area' => $area->name]) : __('Reserve your taxi in :area in minutes.', ['area' => $area->name]) }}
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('pages.home').'#booking-widget' }}" class="ls-btn ls-btn--primary ls-btn--lg">
                        <x-icon name="calendar" class="h-4 w-4" />
                        {{ __('Book Now') }}
                    </a>
                    <a href="{{ route('pages.show', 'contact') }}" class="ls-btn ls-btn--glass ls-btn--lg">{{ __('Get in Touch') }}</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
