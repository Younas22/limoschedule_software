@props(['section'])

@php
    // Every contact detail — address/phone/email/whatsapp/hours/map embed —
    // comes from Settings > General, the single source of truth shared with
    // the footer, WhatsApp button, and invoices. This section is just a
    // placeholder marking where the block renders on the Contact page.
    $officePhone = setting('phone');
    $officeEmail = setting('email');
    $officeAddress = setting('address');
    $officeWhatsapp = setting('whatsapp');
    $officeMapEmbedUrl = setting('google_maps_embed_url');
    $businessHours = setting('business_hours_list');
    $whatsappDigits = $officeWhatsapp ? preg_replace('/\D+/', '', $officeWhatsapp) : null;
@endphp

<section class="ls-section">
    <div class="ls-container ls-container--narrow">
        @if ($section->heading || $section->subheading)
            <x-section-head :eyebrow="__('Contact us')" :heading="$section->heading" :subheading="$section->subheading" />
        @endif

        <div class="ls-contact ls-section-body">
            {{-- Contact form --}}
            <div class="ls-panel">
                <h2 class="text-xl font-extrabold tracking-tight text-luxury-white">{{ __('Send Us a Message') }}</h2>
                <p class="mt-1 text-sm text-luxury-muted">{{ __("We typically respond within a few hours.") }}</p>

                <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="contact-name" class="ls-field-label">{{ __('Name') }}</label>
                            <input type="text" id="contact-name" name="name" value="{{ old('name') }}" required
                                class="ls-input">
                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="ls-field-label">{{ __('Email') }}</label>
                            <input type="email" id="contact-email" name="email" value="{{ old('email') }}" required
                                class="ls-input">
                            @error('email')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-phone" class="ls-field-label">{{ __('Phone') }} <span>({{ __('optional') }})</span></label>
                            <input type="tel" id="contact-phone" name="phone" value="{{ old('phone') }}"
                                class="ls-input">
                            @error('phone')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="contact-subject" class="ls-field-label">{{ __('Subject') }} <span>({{ __('optional') }})</span></label>
                            <input type="text" id="contact-subject" name="subject" value="{{ old('subject') }}"
                                class="ls-input">
                            @error('subject')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="ls-field-label">{{ __('Message') }}</label>
                        <textarea id="contact-message" name="message" rows="5" required
                            class="ls-input">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="ls-btn ls-btn--primary ls-btn--lg w-full sm:w-auto">
                        <x-icon name="mail" class="h-4 w-4" />
                        {{ __('Send Message') }}
                    </button>
                </form>
            </div>

            {{-- Contact details + map --}}
            <div class="space-y-3">
                @if ($officeAddress)
                    <div class="ls-info-card">
                        <span class="ls-icon-badge !h-10 !w-10"><x-icon name="map-pin" class="h-5 w-5" /></span>
                        <div>
                            <p class="ls-info-card__title">{{ __('Office Address') }}</p>
                            <p class="ls-info-card__text">{{ $officeAddress }}</p>
                        </div>
                    </div>
                @endif

                @if ($officePhone)
                    <a href="tel:{{ $officePhone }}" class="ls-info-card">
                        <span class="ls-icon-badge !h-10 !w-10"><x-icon name="phone" class="h-5 w-5" /></span>
                        <div>
                            <p class="ls-info-card__title">{{ __('Phone') }}</p>
                            <p class="ls-info-card__text">{{ $officePhone }}</p>
                        </div>
                    </a>
                @endif

                @if ($officeEmail)
                    <a href="mailto:{{ $officeEmail }}" class="ls-info-card">
                        <span class="ls-icon-badge !h-10 !w-10"><x-icon name="mail" class="h-5 w-5" /></span>
                        <div>
                            <p class="ls-info-card__title">{{ __('Email') }}</p>
                            <p class="ls-info-card__text">{{ $officeEmail }}</p>
                        </div>
                    </a>
                @endif

                @if ($whatsappDigits)
                    <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener" class="ls-info-card">
                        <span class="ls-icon-badge !h-10 !w-10"><x-icon name="chat" class="h-5 w-5" /></span>
                        <div>
                            <p class="ls-info-card__title">{{ __('WhatsApp') }}</p>
                            <p class="ls-info-card__text">{{ $officeWhatsapp }}</p>
                        </div>
                    </a>
                @endif

                @if (setting('business_hours'))
                    <div class="ls-info-card">
                        <span class="ls-icon-badge !h-10 !w-10"><x-icon name="clock" class="h-5 w-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="ls-info-card__title">{{ __('Working Hours') }}</p>
                            <dl class="mt-1.5 space-y-0.5">
                                @foreach ($businessHours as $day => $dayHours)
                                    <div class="flex items-start justify-between gap-3 text-sm text-luxury-muted">
                                        <dt>{{ __(ucfirst($day)) }}</dt>
                                        <dd class="text-end">
                                            @if ($dayHours['closed'])
                                                {{ __('Closed') }}
                                            @else
                                                @foreach ($dayHours['slots'] as $slot)
                                                    <span class="block">
                                                        {{ \Illuminate\Support\Carbon::parse($slot['open'])->format('g:i A') }}
                                                        –
                                                        {{ \Illuminate\Support\Carbon::parse($slot['close'])->format('g:i A') }}
                                                    </span>
                                                @endforeach
                                            @endif
                                        </dd>
                                    </div>
                                @endforeach
                            </dl>
                        </div>
                    </div>
                @endif

                {{-- Google Maps --}}
                <div class="ls-map">
                    @if ($officeMapEmbedUrl)
                        <iframe src="{{ $officeMapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            class="h-64 w-full border-0" allowfullscreen title="{{ __('Office location map') }}"></iframe>
                    @else
                        <div class="flex h-64 w-full flex-col items-center justify-center gap-2 bg-luxury-graphite px-4 text-center">
                            <x-icon name="map-pin" class="h-8 w-8 text-luxury-muted" />
                            <p class="ls-info-card__title">{{ __('Map view coming soon') }}</p>
                            @if ($officeAddress)
                                <p class="max-w-xs text-xs text-luxury-muted">{{ $officeAddress }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
