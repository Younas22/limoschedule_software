@php $admin = auth()->guard('admin')->user(); @endphp

<div x-data="{ open: false }" class="relative">
    <button @click="open = !open" @click.outside="open = false"
        class="la-account">
        <img src="{{ $admin?->avatar_url }}" alt="{{ $admin?->name }}"
            onerror="this.src='https://ui-avatars.com/api/?background=c9a24b&color=0a0a0a&name={{ urlencode($admin?->name ?? 'Admin') }}'">
        <span class="hidden max-w-[9rem] truncate text-sm font-bold text-luxury-white md:inline">{{ $admin?->name }}</span>
        <svg class="h-4 w-4 text-luxury-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div x-show="open" x-cloak x-transition
        class="la-menu">
        <div class="border-b border-luxury-border px-4 py-3">
            <p class="text-sm font-semibold text-luxury-white">{{ $admin?->name }}</p>
            <p class="mt-0.5 truncate text-xs text-luxury-muted">{{ $admin?->email }}</p>
        </div>

        <div class="py-1">
            <a href="{{ route('admin.profile.edit') }}" class="la-menu__item">
                {{ __('My Profile') }}
            </a>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-luxury-border">
            @csrf
            <button type="submit" class="la-menu__item !text-red-500">
                {{ __('Sign Out') }}
            </button>
        </form>
    </div>
</div>
