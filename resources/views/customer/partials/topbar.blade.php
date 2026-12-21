@php
    $customer = auth()->guard('customer')->user();
    $activeCurrencies = \App\Models\Currency::active();
    $currentCurrency = active_currency();
    $activeLanguages = \App\Models\Language::active();
    $currentLanguage = $activeLanguages->firstWhere('code', app()->getLocale()) ?? $activeLanguages->first();
    $isDashboard = request()->routeIs('customer.dashboard');
@endphp

<header class="la-topbar">
    <button type="button" class="la-iconbtn la-iconbtn--plain la-sidebar-toggle" onclick="window.laSidebar.toggle()" aria-label="{{ __('Menu') }}" title="{{ __('Menu') }}">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3.75" y="4.5" width="16.5" height="15" rx="2.25" />
            <path stroke-linecap="round" d="M9.75 4.5v15" />
        </svg>
    </button>
    {{-- Hamburger (Home) / Back (inner pages) — on mobile only, the sidebar
         is always reachable via the bottom nav's Menu tab too. --}}
    @if ($isDashboard)
        <button @click="sidebarOpen = true" class="la-iconbtn la-iconbtn--plain lg:hidden" aria-label="{{ __('Menu') }}">
            <x-icon name="menu" class="h-6 w-6" />
        </button>
    @else
        <button type="button" onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ route('customer.dashboard') }}')"
            class="la-iconbtn la-iconbtn--plain lg:hidden" aria-label="{{ __('Back') }}">
            <x-icon name="chevron-left" class="h-6 w-6 rtl:rotate-180" />
        </button>
    @endif

    <div class="min-w-0 flex-1">
        <h1 class="la-topbar__h">{{ $title ?? __('Overview') }}</h1>
    </div>

    <div class="ms-auto flex shrink-0 items-center gap-1.5 sm:gap-2">
        {{-- Theme / language / currency — desktop topbar only; on phones
             and tablets the same controls live in the mobile menu drawer
             (customer.partials.sidebar) so the header stays uncluttered. --}}
        <div class="hidden items-center gap-2 lg:flex">
            <button type="button" @click="toggleTheme()" aria-label="{{ __('Toggle appearance') }}"
                class="la-iconbtn">
                <svg x-show="theme === 'dark'" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
                <svg x-show="theme === 'light'" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                </svg>
            </button>

            <x-language-switcher variant="topbar" action="js" />

            @if ($currentCurrency && $activeCurrencies->count() > 1)
                <div x-data="{ open: false }" class="relative inline-block">
                    <button type="button" @click="open = !open" @click.outside="open = false"
                        class="tap-scale flex h-9 items-center gap-1 rounded-lg border border-luxury-border px-2.5 text-xs font-medium text-luxury-muted transition hover:border-luxury-gold/40 hover:text-luxury-white">
                        <span class="font-semibold">{{ $currentCurrency->symbol }}</span>
                        <span>{{ $currentCurrency->code }}</span>
                        <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                    </button>
                    <div x-show="open" x-cloak x-transition class="absolute end-0 top-full z-30 w-48 overflow-hidden rounded-xl border border-luxury-border bg-luxury-charcoal shadow-xl">
                        @foreach ($activeCurrencies as $currencyOption)
                            <form method="POST" action="{{ route('currency.switch', $currencyOption->code) }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-start text-sm transition hover:bg-luxury-graphite {{ $currencyOption->code === $currentCurrency->code ? 'text-luxury-gold' : 'text-luxury-muted' }}">
                                    <span class="w-5 shrink-0 text-center font-semibold">{{ $currencyOption->symbol }}</span> {{ $currencyOption->name }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <x-push-notification-badge />
        @include('customer.partials.notifications')
        @include('customer.partials.profile-menu')
    </div>
</header>
