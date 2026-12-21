@php
    $direction = \App\Models\Language::findActiveByCode(app()->getLocale())?->direction ?? 'ltr';
    $themeMode = session('customer_theme_mode', setting('theme_mode', 'dark'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction }}"
    data-theme="{{ $themeMode }}" class="{{ $themeMode === 'light' ? '' : 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'My Account' }} — {{ setting('company_name', config('app.name', 'Limo Schedule')) }}</title>
    <link rel="icon" href="{{ setting('favicon_url') ?: asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <x-locale-font />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen font-sans antialiased">
    @include('components.page-progress')
    @include('components.notifications')

    @php
        // Photo for the left panel: the first active vehicle with an image.
        $authPhoto = \App\Models\Vehicle::active()->whereNotNull('image')->orderBy('id', 'desc')->first()?->image_url;
    @endphp

    {{-- Split auth screen — styles: resources/css/limo-theme.css (.ls-auth*). --}}
    <div class="ls-auth la-app">
        <aside class="ls-auth__aside theme-dark-scope">
            @if ($authPhoto)
                <img src="{{ $authPhoto }}" alt="">
            @endif
            <p class="ls-eyebrow">{{ setting('company_name', config('app.name')) }}</p>
            <p class="mt-4 max-w-md text-4xl font-extrabold leading-tight tracking-tight">{{ __('Premium rides,') }} <span class="ls-accent">{{ __('managed in one place.') }}</span></p>
            <p class="mt-4 max-w-md text-white/70">{{ setting('tagline') ?: __('Bookings, trips, payments and support — all from your account.') }}</p>
        </aside>

        <main class="ls-auth__main">
            <div class="dashboard-page-enter w-full max-w-[27rem]">
                <a href="{{ route('pages.home') }}" class="mb-8 flex justify-center">
                    @if (setting('logo_url'))
                        <img src="{{ setting('logo_url') }}" alt="{{ setting('company_name') }}" class="ls-auth-logo h-11 w-auto max-w-[230px] object-contain {{ setting('logo_dark_url') ? 'ls-logo-on-dark' : '' }}">
                        @if (setting('logo_dark_url'))
                            <img src="{{ setting('logo_dark_url') }}" alt="{{ setting('company_name') }}" class="ls-auth-logo ls-logo-on-light h-11 w-auto max-w-[230px] object-contain">
                        @endif
                    @else
                        <span class="text-xl font-extrabold">{{ setting('company_name', config('app.name', 'Limo Schedule')) }}</span>
                    @endif
                </a>

                <div class="ls-auth__card">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-luxury-muted">&copy; {{ now()->year }} {{ setting('company_name', config('app.name')) }}. {{ __('All rights reserved.') }}</p>
            </div>
        </main>
    </div>
</body>
</html>
