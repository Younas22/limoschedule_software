@props([
    // Trigger look: pill (public header), footer, mobile (public mobile menu),
    // topbar (admin / customer / driver topbar), panel (customer sidebar).
    'variant' => 'topbar',
    // form = POST to a locale route; js = call setLocale() from the parent
    // Alpine scope (customer / driver shells save it on the account).
    'action' => 'form',
    'route' => 'locale.switch',
    // Where the small dropdown opens (only used for 3 or fewer languages).
    'drop' => 'down',
])

@php
    $languages = \App\Models\Language::active();
    $current = $languages->firstWhere('code', app()->getLocale()) ?? $languages->first();
    // Up to three languages fit a small dropdown; more than that gets a
    // searchable modal so the list never turns into a long scrolling menu.
    $useModal = $languages->count() > 3;
    $haystacks = $languages->map(fn ($l) => mb_strtolower($l->name.' '.$l->native_name.' '.$l->code))->values();
@endphp

@if ($current && $languages->count() > 1)
    <div x-data="{
            open: false,
            modal: false,
            q: '',
            useModal: @js($useModal),
            haystacks: @js($haystacks),
            toggle() {
                if (this.useModal) { this.q = ''; this.modal = true; } else { this.open = !this.open; }
            },
            matches(haystack) { return haystack.includes(this.q.trim().toLowerCase()); },
            get noMatch() { return ! this.haystacks.some((h) => this.matches(h)); },
        }"
        x-effect="document.documentElement.classList.toggle('lsw-lock', modal)"
        @keydown.escape.window="open = false; modal = false"
        {{ $attributes->class(['lsw', 'lsw--'.$variant]) }}>

        {{-- Trigger --}}
        <button type="button" @click="toggle()" @click.outside="open = false"
            class="lsw-trigger lsw-trigger--{{ $variant }}"
            aria-haspopup="{{ $useModal ? 'dialog' : 'menu' }}" :aria-expanded="(open || modal).toString()"
            aria-label="{{ __('Language') }}">
            <x-language-flag :language="$current" />
            @if ($variant !== 'pill')
                <span class="lsw-trigger__label">{{ $variant === 'mobile' ? strtoupper($current->code) : ($current->native_name ?: $current->name) }}</span>
            @endif
            @if ($variant !== 'footer')
                <x-icon name="chevron-down" class="lsw-trigger__chevron" />
            @endif
        </button>

        @unless ($useModal)
            {{-- Small dropdown (3 or fewer languages) --}}
            <div x-show="open" x-cloak x-transition class="lsw-menu lsw-menu--{{ $drop }} lsw-menu--{{ $variant }}" role="menu">
                @foreach ($languages as $language)
                    @php $active = $language->code === $current->code; @endphp
                    @if ($action === 'js')
                        <button type="button" role="menuitem" @click="open = false; setLocale('{{ $language->code }}')"
                            class="lsw-menu__item {{ $active ? 'is-active' : '' }}">
                            <x-language-flag :language="$language" />
                            <span>{{ $language->native_name ?: $language->name }}</span>
                        </button>
                    @else
                        <form method="POST" action="{{ route($route, $language->code) }}">
                            @csrf
                            <button type="submit" role="menuitem" class="lsw-menu__item {{ $active ? 'is-active' : '' }}">
                                <x-language-flag :language="$language" />
                                <span>{{ $language->native_name ?: $language->name }}</span>
                            </button>
                        </form>
                    @endif
                @endforeach
            </div>
        @else
            {{-- Modal (more than 3 languages) — teleported to <body> so no
                 header blur / overflow can clip or trap it. --}}
            <template x-teleport="body">
                <div x-show="modal" x-cloak class="lsw-modal" role="dialog" aria-modal="true" aria-labelledby="lsw-title-{{ $variant }}">
                    <div x-show="modal" x-transition.opacity class="lsw-modal__backdrop" @click="modal = false"></div>

                    <div x-show="modal" x-transition class="lsw-modal__panel"
                        x-effect="if (modal && window.matchMedia('(min-width: 640px)').matches) $nextTick(() => $refs.search?.focus())">
                        <div class="lsw-modal__head">
                            <div class="lsw-modal__icon">
                                <svg fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zm0 0c2.5-2.4 3.75-5.4 3.75-9S14.5 5.4 12 3m0 18c-2.5-2.4-3.75-5.4-3.75-9S9.5 5.4 12 3M3.6 9h16.8M3.6 15h16.8" />
                                </svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <h2 id="lsw-title-{{ $variant }}" class="lsw-modal__title">{{ __('Language') }}</h2>
                                <p class="lsw-modal__sub">{{ __(':count languages available', ['count' => $languages->count()]) }}</p>
                            </div>
                            <button type="button" class="lsw-modal__close" @click="modal = false" aria-label="{{ __('Close') }}">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="lsw-modal__search">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                            </svg>
                            <input type="search" x-ref="search" x-model="q" placeholder="{{ __('Search languages…') }}" autocomplete="off">
                        </div>

                        <div class="lsw-modal__grid">
                            @foreach ($languages as $language)
                                @php
                                    $active = $language->code === $current->code;
                                    $haystack = mb_strtolower($language->name.' '.$language->native_name.' '.$language->code);
                                @endphp
                                <div x-show="matches(@js($haystack))">
                                    @if ($action === 'js')
                                        <button type="button" @click="modal = false; setLocale('{{ $language->code }}')"
                                            class="lsw-card {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="true" @endif>
                                            <x-language-card :language="$language" :active="$active" />
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route($route, $language->code) }}">
                                            @csrf
                                            <button type="submit" class="lsw-card {{ $active ? 'is-active' : '' }}" @if ($active) aria-current="true" @endif>
                                                <x-language-card :language="$language" :active="$active" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <p x-show="noMatch" x-cloak class="lsw-modal__empty">
                            {{ __('No matching language.') }}
                        </p>
                    </div>
                </div>
            </template>
        @endunless
    </div>
@endif
