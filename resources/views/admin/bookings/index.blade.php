<x-admin.layouts.app :title="__('Bookings')">
    @php
        $statusTone = ['pending' => 'amber', 'confirmed' => 'blue', 'assigned' => 'violet', 'in_progress' => 'blue', 'completed' => 'green', 'cancelled' => 'red'];
        $allCount = $statusCounts->sum();
        $baseQuery = request()->only(['type', 'q']);
    @endphp

    <div x-data="{ selected: [], payFor: null }">
        {{-- Header --}}
        <div class="la-pagehead">
            <div>
                <h2 class="la-pagehead__title">{{ __('Bookings') }}</h2>
                <p class="la-pagehead__sub">{{ __('Every ride request in one place — filter, assign, and get paid.') }}</p>
            </div>
            @permission('bookings.create')
                @if (booking_setting('manual_booking_enabled', true))
                    <a href="{{ route('admin.bookings.create') }}" class="la-btn la-btn--primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        {{ __('New Booking') }}
                    </a>
                @else
                    <span class="la-btn la-btn--secondary cursor-not-allowed opacity-60" title="{{ __('Manual booking is disabled in Booking Settings') }}">{{ __('Manual Booking Disabled') }}</span>
                @endif
            @endpermission
        </div>

        {{-- Status tabs --}}
        <div class="la-tabs mb-4">
            <a href="{{ route('admin.bookings.index', $baseQuery) }}" class="la-tab {{ ! request()->filled('status') ? 'is-active' : '' }}">
                {{ __('All') }} <span class="la-tab__count">{{ $allCount }}</span>
            </a>
            @foreach (\App\Models\Booking::STATUSES as $value => $label)
                <a href="{{ route('admin.bookings.index', $baseQuery + ['status' => $value]) }}" class="la-tab {{ request('status') === $value ? 'is-active' : '' }}">
                    <span class="la-dot la-dot--{{ $statusTone[$value] ?? 'gray' }}"></span>
                    {{ __($label) }} <span class="la-tab__count">{{ $statusCounts[$value] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        {{-- Search + type filter --}}
        <form method="GET" class="la-card mb-4 flex flex-col gap-3 p-3 sm:flex-row sm:items-center">
            @if (request()->filled('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <label class="relative flex-1">
                <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-luxury-muted" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search booking #, customer, phone or address…') }}" class="la-input !ps-9">
            </label>
            <select name="type" onchange="this.form.submit()" class="la-input sm:!w-48">
                <option value="">{{ __('All trip types') }}</option>
                @foreach (\App\Models\Booking::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ __($label) }}</option>
                @endforeach
            </select>
            <button type="submit" class="la-btn la-btn--secondary">{{ __('Search') }}</button>
            @if (request()->hasAny(['status', 'type', 'q']))
                <a href="{{ route('admin.bookings.index') }}" class="la-btn la-btn--ghost">{{ __('Clear') }}</a>
            @endif
        </form>

        {{-- Bulk delete bar --}}
        @permission('bookings.delete')
            <form method="POST" action="{{ route('admin.bookings.bulk-destroy') }}"
                @submit="if (! confirm('Delete ' + selected.length + ' selected booking(s)? This cannot be undone.')) $event.preventDefault();">
                @csrf
                <template x-for="id in selected" :key="id">
                    <input type="hidden" name="booking_ids[]" :value="id">
                </template>
                <div x-show="selected.length > 0" x-cloak class="la-alert la-alert--error items-center justify-between">
                    <span><span x-text="selected.length"></span> {{ __('booking(s) selected') }}</span>
                    <button type="submit" class="la-btn la-btn--danger la-btn--sm">{{ __('Delete Selected') }}</button>
                </div>
            </form>
        @endpermission

        {{-- Desktop table --}}
        <div class="la-card hidden overflow-hidden md:block">
            <div class="overflow-x-auto">
                <table class="la-table">
                    <thead>
                        <tr>
                            @permission('bookings.delete')
                                <th class="w-10">
                                    <input type="checkbox" class="la-check" aria-label="{{ __('Select all') }}"
                                        @change="selected = $event.target.checked ? {{ $bookings->pluck('id')->toJson() }} : []">
                                </th>
                            @endpermission
                            <th>{{ __('Booking') }}</th>
                            <th>{{ __('Customer') }}</th>
                            <th>{{ __('Trip') }}</th>
                            <th>{{ __('Driver / Vehicle') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-end">{{ __('Fare') }}</th>
                            <th class="text-end">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            @php $waLink = $whatsapp->linkFor($booking); @endphp
                            <tr>
                                @permission('bookings.delete')
                                    <td><input type="checkbox" value="{{ $booking->id }}" x-model.number="selected" class="la-check" aria-label="{{ __('Select') }}"></td>
                                @endpermission
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="whitespace-nowrap font-bold text-luxury-white hover:text-luxury-gold">{{ $booking->booking_number }}</a>
                                    <span class="block text-xs text-luxury-muted">{{ $booking->type_label }}</span>
                                </td>
                                <td>
                                    <span class="block whitespace-nowrap font-semibold text-luxury-white">{{ $booking->customer?->name ?? '—' }}</span>
                                    <span class="block whitespace-nowrap text-xs text-luxury-muted">{{ $booking->customer?->phone }}</span>
                                </td>
                                <td class="max-w-[16rem]">
                                    <span class="block truncate text-luxury-white" title="{{ $booking->pickup_location }} → {{ $booking->dropoff_location }}">{{ $booking->pickup_location }} <span class="text-luxury-gold">&rarr;</span> {{ $booking->dropoff_location ?: '—' }}</span>
                                    <span class="block text-xs text-luxury-muted">{{ $booking->pickup_datetime->format('D, M d · H:i') }}</span>
                                </td>
                                <td>
                                    @if ($booking->driver)
                                        <span class="block font-semibold text-luxury-white">{{ $booking->driver->name }}</span>
                                    @else
                                        <span class="la-badge la-badge--red">{{ __('Unassigned') }}</span>
                                    @endif
                                    <span class="block text-xs text-luxury-muted">{{ $booking->vehicle?->name ?? '—' }}</span>
                                </td>
                                <td>
                                    @permission('bookings.edit')
                                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                            @csrf
                                            <select name="status" onchange="this.form.submit()" aria-label="{{ __('Change status') }}"
                                                class="la-status la-badge--{{ $statusTone[$booking->status] ?? 'gray' }}">
                                                @foreach (\App\Models\Booking::STATUSES as $value => $label)
                                                    <option value="{{ $value }}" @selected($booking->status === $value)>{{ __($label) }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        <x-admin.booking-status :status="$booking->status" />
                                    @endpermission
                                </td>
                                <td class="text-end">
                                    <span class="block font-extrabold text-luxury-white">{{ currency($booking->fare_amount) }}</span>
                                    <span class="la-badge {{ $booking->payment_status === 'paid' ? 'la-badge--green' : 'la-badge--gray' }} mt-1">{{ $booking->payment_status_label }}</span>
                                    @if ($booking->refund_status && $booking->refund_status !== 'not_applicable')
                                        <span class="mt-1 block text-xs {{ $booking->refund_status === 'refunded' ? 'text-emerald-500' : 'text-amber-500' }}">{{ $booking->refund_status_label }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="la-actions">
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('View') }}</a>
                                        @permission('bookings.edit')
                                            <a href="{{ route('admin.bookings.edit', $booking) }}" class="la-act" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}"><x-icon name="pencil" class="h-4 w-4" /></a>
                                            @if ($booking->payment_status !== 'paid')
                                                <button type="button" class="la-act la-act--green" title="{{ __('Mark Paid') }}" aria-label="{{ __('Mark Paid') }}"
                                                    @click="payFor = { url: {{ \Illuminate\Support\Js::from(route('admin.bookings.mark-paid', $booking)) }}, number: {{ \Illuminate\Support\Js::from($booking->booking_number) }}, amount: {{ \Illuminate\Support\Js::from(currency($booking->fare_amount)) }} }">
                                                    <x-icon name="cash" class="h-4 w-4" />
                                                </button>
                                            @endif
                                            @if ($booking->refund_status === 'pending')
                                                <form method="POST" action="{{ route('admin.bookings.process-refund', $booking) }}" onsubmit="return confirm('{{ __('Process the refund for this booking?') }}');">
                                                    @csrf
                                                    <button type="submit" class="la-act la-act--green" title="{{ __('Process Refund') }}" aria-label="{{ __('Process Refund') }}"><x-icon name="arrow-down" class="h-4 w-4" /></button>
                                                </form>
                                            @endif
                                        @endpermission
                                        <a href="{{ route('booking.invoice', $booking->booking_number) }}" target="_blank" rel="noopener" class="la-act" title="{{ __('Invoice') }}" aria-label="{{ __('Invoice') }}"><x-icon name="download" class="h-4 w-4" /></a>
                                        @if ($waLink)
                                            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="la-act la-act--green" title="{{ __('WhatsApp') }}" aria-label="{{ __('WhatsApp') }}"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.32 4.97L2.05 22l5.25-1.38a9.9 9.9 0 004.74 1.21h.005c5.46 0 9.9-4.45 9.9-9.92 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm5.8 14.03c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.12.11-1.8-.11-.42-.13-.96-.31-1.65-.6-2.9-1.25-4.8-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.19 0 .39 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.09.19-.14.31-.28.48-.14.16-.29.36-.42.48-.14.13-.29.28-.13.55.17.28.74 1.22 1.6 1.98 1.1.97 2.02 1.28 2.31 1.42.29.14.46.12.63-.07.17-.19.72-.83.91-1.11.19-.29.38-.24.63-.14.26.1 1.65.78 1.93.92.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg></a>
                                        @endif
                                        @permission('bookings.delete')
                                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('{{ __('Delete this booking?') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="la-act la-act--red" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}"><x-icon name="close" class="h-4 w-4" /></button>
                                            </form>
                                        @endpermission
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="la-empty">{{ __('No bookings found.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Mobile cards --}}
        <div class="space-y-3 md:hidden">
            @forelse ($bookings as $booking)
                @php $waLinkMobile = $whatsapp->linkFor($booking); @endphp
                <div class="la-card p-4">
                    <div class="flex items-start justify-between gap-3">
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="min-w-0">
                            <span class="block truncate text-sm font-extrabold text-luxury-white">{{ $booking->customer?->name ?? __('Guest') }}</span>
                            <span class="block text-xs text-luxury-muted">{{ $booking->booking_number }} &middot; {{ $booking->type_label }}</span>
                        </a>
                        <span class="shrink-0 text-end">
                            <span class="block text-sm font-extrabold text-luxury-white">{{ currency($booking->fare_amount) }}</span>
                            <span class="la-badge {{ $booking->payment_status === 'paid' ? 'la-badge--green' : 'la-badge--gray' }}">{{ $booking->payment_status_label }}</span>
                        </span>
                    </div>

                    <div class="mt-3 rounded-xl bg-luxury-graphite p-3 text-xs">
                        <p class="truncate text-luxury-white">{{ $booking->pickup_location }} <span class="text-luxury-gold">&rarr;</span> {{ $booking->dropoff_location ?: '—' }}</p>
                        <p class="mt-1 text-luxury-muted">{{ $booking->pickup_datetime->format('D, M d · H:i') }} &middot; {{ $booking->driver?->name ?? __('Unassigned') }}</p>
                    </div>

                    <div class="mt-3 flex items-center gap-2">
                        @permission('bookings.edit')
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex-1">
                                @csrf
                                <select name="status" onchange="this.form.submit()" aria-label="{{ __('Change status') }}" class="la-status la-status--block la-badge--{{ $statusTone[$booking->status] ?? 'gray' }}">
                                    @foreach (\App\Models\Booking::STATUSES as $value => $label)
                                        <option value="{{ $value }}" @selected($booking->status === $value)>{{ __($label) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @else
                            <x-admin.booking-status :status="$booking->status" class="flex-1" />
                        @endpermission
                        <a href="{{ route('admin.bookings.show', $booking) }}" class="la-btn la-btn--secondary la-btn--sm">{{ __('View') }}</a>
                        @if ($waLinkMobile)
                            <a href="{{ $waLinkMobile }}" target="_blank" rel="noopener" class="la-act la-act--green" aria-label="{{ __('WhatsApp') }}"><svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.46 1.32 4.97L2.05 22l5.25-1.38a9.9 9.9 0 004.74 1.21h.005c5.46 0 9.9-4.45 9.9-9.92 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm5.8 14.03c-.24.68-1.4 1.3-1.94 1.38-.5.08-1.12.11-1.8-.11-.42-.13-.96-.31-1.65-.6-2.9-1.25-4.8-4.17-4.94-4.36-.14-.19-1.18-1.57-1.18-3 0-1.42.75-2.12 1.01-2.41.27-.29.58-.36.78-.36.19 0 .39 0 .55.01.18.01.42-.07.65.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.09.19-.14.31-.28.48-.14.16-.29.36-.42.48-.14.13-.29.28-.13.55.17.28.74 1.22 1.6 1.98 1.1.97 2.02 1.28 2.31 1.42.29.14.46.12.63-.07.17-.19.72-.83.91-1.11.19-.29.38-.24.63-.14.26.1 1.65.78 1.93.92.28.14.47.21.54.33.07.12.07.68-.17 1.36z"/></svg></a>
                        @endif
                        @permission('bookings.edit')
                            <a href="{{ route('admin.bookings.edit', $booking) }}" class="la-act" aria-label="{{ __('Edit') }}"><x-icon name="pencil" class="h-4 w-4" /></a>
                        @endpermission
                    </div>
                </div>
            @empty
                <div class="la-card la-empty">{{ __('No bookings found.') }}</div>
            @endforelse
        </div>

        {{-- Mark-paid dialog --}}
        @permission('bookings.edit')
            <div x-show="payFor" x-cloak class="la-modal" @keydown.escape.window="payFor = null" role="dialog" aria-modal="true">
                <div class="la-modal__backdrop" @click="payFor = null"></div>
                <form method="POST" :action="payFor ? payFor.url : ''" class="la-modal__panel" x-show="payFor" x-transition>
                    @csrf
                    <p class="text-lg font-extrabold text-luxury-white">{{ __('Mark as paid') }}</p>
                    <p class="mt-1 text-sm text-luxury-muted"><span x-text="payFor?.number"></span> &middot; <span x-text="payFor?.amount"></span></p>
                    <label class="la-label mt-5" for="pay-gateway">{{ __('How was it paid?') }}</label>
                    <select id="pay-gateway" name="payment_gateway" class="la-input">
                        @foreach (\App\Models\Booking::PAYMENT_GATEWAYS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="mt-6 flex justify-end gap-2">
                        <button type="button" class="la-btn la-btn--ghost" @click="payFor = null">{{ __('Cancel') }}</button>
                        <button type="submit" class="la-btn la-btn--primary">{{ __('Confirm payment') }}</button>
                    </div>
                </form>
            </div>
        @endpermission
    </div>
</x-admin.layouts.app>
