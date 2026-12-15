<x-admin.layouts.app :title="__('Notifications')">
    <div class="la-pagehead">
        <div>
            <h2 class="la-pagehead__title">{{ __('Notifications') }}</h2>
            <p class="mt-1 text-sm text-luxury-muted">{{ __('Booking activity across your fleet, delivered to your admin panel and email.') }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.notification-settings.edit') }}" class="la-btn la-btn--secondary">
                {{ __('Preferences') }}
            </a>
            @if ($notifications->getCollection()->whereNull('read_at')->isNotEmpty())
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="la-btn la-btn--secondary">
                        {{ __('Mark All Read') }}
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="la-card overflow-hidden">
        <div class="divide-y divide-luxury-border/60">
            @forelse ($notifications as $notification)
                <div class="group relative">
                    <x-admin.notification-item :notification="$notification" />
                    <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}" class="absolute end-3 top-3 opacity-0 transition group-hover:opacity-100">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md p-1 text-luxury-muted hover:text-red-400" title="{{ __('Remove') }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <p class="la-empty">{{ __('No notifications yet.') }}</p>
            @endforelse
        </div>
    </div>

    @if ($notifications->hasPages())
        <div class="mt-6 flex items-center justify-between text-sm text-luxury-muted">
            <div>
                @if ($notifications->onFirstPage())
                    <span class="la-btn la-btn--secondary la-btn--sm cursor-not-allowed opacity-40">{{ __('Previous') }}</span>
                @else
                    <a href="{{ $notifications->previousPageUrl() }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Previous') }}</a>
                @endif
            </div>
            <p>{{ __('Page :current of :last', ['current' => $notifications->currentPage(), 'last' => $notifications->lastPage()]) }}</p>
            <div>
                @if ($notifications->hasMorePages())
                    <a href="{{ $notifications->nextPageUrl() }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Next') }}</a>
                @else
                    <span class="la-btn la-btn--secondary la-btn--sm cursor-not-allowed opacity-40">{{ __('Next') }}</span>
                @endif
            </div>
        </div>
    @endif
</x-admin.layouts.app>
