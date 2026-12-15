<x-admin.layouts.app :title="__('Drivers Report')">
    <div class="la-pagehead">
        <div>
            <h2 class="la-pagehead__title">{{ __('Drivers Report') }}</h2>
            <p class="mt-1 text-sm text-luxury-muted">{{ __('Completed trips, revenue, and commission earned per driver.') }}</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="text-xs text-luxury-muted hover:text-luxury-gold">&larr; {{ __('Back to Reports') }}</a>
    </div>

    <div class="la-card mb-6 flex flex-col gap-4 p-5 sm:flex-row sm:items-end sm:justify-between">
        <form method="GET">
            <x-admin.reports.date-filter :from="$from" :to="$to" />
        </form>
        <x-admin.reports.export-buttons report="drivers" />
    </div>

    {{-- Desktop: table --}}
    <div class="la-card hidden overflow-hidden sm:block">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-sm">
                <thead>
                    <tr class="border-b border-luxury-border text-xs uppercase tracking-wider text-luxury-muted">
                        <th class="px-6 py-3 font-medium">{{ __('Driver') }}</th>
                        <th class="px-6 py-3 text-end font-medium">{{ __('Completed Trips') }}</th>
                        <th class="px-6 py-3 text-end font-medium">{{ __('Revenue') }}</th>
                        <th class="px-6 py-3 text-end font-medium">{{ __('Commission') }}</th>
                        <th class="px-6 py-3 text-end font-medium">{{ __('Avg Rating') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-luxury-border/60">
                    @forelse ($rows as $driver)
                        <tr class="hover:bg-luxury-graphite">
                            <td class="px-6 py-3 font-medium text-luxury-white">{{ $driver->name }}</td>
                            <td class="px-6 py-3 text-end text-luxury-muted">{{ number_format($driver->bookings_count) }}</td>
                            <td class="px-6 py-3 text-end font-medium text-luxury-gold">{{ currency($driver->revenue ?? 0) }}</td>
                            <td class="px-6 py-3 text-end text-luxury-muted">{{ currency(((float) ($driver->revenue ?? 0)) * ((float) $driver->commission_rate / 100)) }}</td>
                            <td class="px-6 py-3 text-end text-luxury-muted">{{ $driver->average_rating ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="la-empty">{{ __('No drivers found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile: cards --}}
    <div class="space-y-3 sm:hidden">
        @forelse ($rows as $driver)
            <div class="la-card p-4">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-sm font-medium text-luxury-white">{{ $driver->name }}</p>
                    <span class="shrink-0 text-sm font-semibold text-luxury-gold">{{ currency($driver->revenue ?? 0) }}</span>
                </div>
                <div class="mt-3 grid grid-cols-3 gap-3 border-t border-luxury-border pt-3 text-xs">
                    <div>
                        <p class="text-luxury-muted">{{ __('Trips') }}</p>
                        <p class="mt-0.5 font-medium text-luxury-white">{{ number_format($driver->bookings_count) }}</p>
                    </div>
                    <div>
                        <p class="text-luxury-muted">{{ __('Commission') }}</p>
                        <p class="mt-0.5 font-medium text-luxury-white">{{ currency(((float) ($driver->revenue ?? 0)) * ((float) $driver->commission_rate / 100)) }}</p>
                    </div>
                    <div>
                        <p class="text-luxury-muted">{{ __('Rating') }}</p>
                        <p class="mt-0.5 font-medium text-luxury-white">{{ $driver->average_rating ?? '—' }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="la-card la-empty">
                {{ __('No drivers found.') }}
            </div>
        @endforelse
    </div>

    @if ($rows->hasPages())
        <div class="mt-6 flex items-center justify-between text-sm text-luxury-muted">
            <div>
                @if ($rows->onFirstPage())
                    <span class="la-btn la-btn--secondary la-btn--sm cursor-not-allowed opacity-40">{{ __('Previous') }}</span>
                @else
                    <a href="{{ $rows->previousPageUrl() }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Previous') }}</a>
                @endif
            </div>
            <p>{{ __('Page :current of :last', ['current' => $rows->currentPage(), 'last' => $rows->lastPage()]) }}</p>
            <div>
                @if ($rows->hasMorePages())
                    <a href="{{ $rows->nextPageUrl() }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('Next') }}</a>
                @else
                    <span class="la-btn la-btn--secondary la-btn--sm cursor-not-allowed opacity-40">{{ __('Next') }}</span>
                @endif
            </div>
        </div>
    @endif
</x-admin.layouts.app>
