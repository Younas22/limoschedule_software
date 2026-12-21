@php
    $direction = \App\Models\Language::findActiveByCode(app()->getLocale())?->direction ?? 'ltr';
    // The admin panel's own dark/light preference — session-scoped and
    // separate from Setting::theme_mode (the public website's theme), so
    // toggling it here never changes what customers see on the live site.
    $adminThemeMode = session('admin_theme_mode', setting('theme_mode', 'dark'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $direction }}" data-theme="{{ $adminThemeMode }}" class="{{ $adminThemeMode === 'light' ? '' : 'dark' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} — {{ setting('company_name', config('app.name', 'Limo Schedule')) }}</title>
    <link rel="icon" href="{{ setting('favicon_url') ?: asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <x-locale-font />

    <x-sidebar-state />

    {{-- Windows doesn't render flag emoji, so the topbar language switcher
         uses this CSS sprite library instead (matches driver/public). --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/css/flag-icons.min.css">

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="min-h-screen font-sans antialiased">
    {{-- Admin shell — styles in resources/css/limo-admin.css (.la-*). --}}
    <div x-data="{ sidebarOpen: false }" class="la-app la-shell">

        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="la-overlay" x-transition.opacity></div>

        {{-- Sidebar (always dark) --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '{{ $direction === 'rtl' ? 'translate-x-full' : '-translate-x-full' }}'"
            class="la-sidebar theme-dark-scope" @keydown.escape.window="sidebarOpen = false">
            @include('admin.partials.sidebar')
        </aside>

        {{-- Main column (min-w-0 keeps wide content from overflowing the page). --}}
        <div class="la-main">
            @include('admin.partials.topbar')

            <main class="la-content">
                @if (session('status'))
                    <div class="la-alert la-alert--success" role="status">
                        <x-icon name="check-circle" class="h-5 w-5 shrink-0" />
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="la-alert la-alert--error" role="alert">
                        <x-icon name="close" class="h-5 w-5 shrink-0" />
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{ $slot }}
            </main>

            @include('admin.partials.footer')
        </div>

        {{-- Bottom navigation (mobile/tablet) --}}
        @include('admin.partials.bottom-nav')
    </div>

    <x-push-sound-listener />

    @stack('scripts')
</body>
</html>
