@props(['booking', 'refreshable' => false])

{{-- Live flight card for airport pickups — styles: resources/css/limo-admin.css (.lf-*). --}}
@if ($booking->flight_number)
    @php
        $f = $booking->flight_info ?? [];
        $notFound = (bool) ($f['not_found'] ?? false);
        $configured = filled(config('services.aerodatabox.key'));
        $status = $f['status'] ?? null;
        $tone = match (strtolower((string) $status)) {
            'landed', 'arrived' => 'green',
            'cancelled', 'canceledUncertain', 'diverted' => 'red',
            'delayed' => 'amber',
            'enroute', 'departed', 'approaching', 'boarding', 'gateclosed', 'checkin' => 'blue',
            default => 'gray',
        };
        $statusLabel = match (strtolower((string) $status)) {
            'enroute' => __('In the air'),
            'expected' => __('On schedule'),
            'gateclosed' => __('Gate closed'),
            'checkin' => __('Check-in'),
            'canceleduncertain' => __('Maybe cancelled'),
            default => $status ? __(ucfirst($status)) : null,
        };
        $show = fn ($t, $fmt = 'H:i') => $t ? \Carbon\Carbon::parse($t)->format($fmt) : null;
        $delay = $f['delay_minutes'] ?? null;
        $landedOrExpected = $f['landed_at'] ?? $f['expected_arrival'] ?? null;
    @endphp

    <div class="la-card lf">
        <div class="la-card__head flex-wrap">
            <div class="flex items-center gap-3">
                <span class="lf__icon"><x-icon name="plane" class="h-5 w-5" /></span>
                <div>
                    <p class="la-card__title">{{ __('Flight :number', ['number' => $booking->flight_number]) }}</p>
                    <p class="la-card__sub">{{ $f['airline'] ?? __('Live flight status') }}</p>
                </div>
            </div>
            @if ($statusLabel)
                <span class="lf__status lf__status--{{ $tone }}"><span class="lf__pulse"></span>{{ $statusLabel }}</span>
            @endif
        </div>

        <div class="la-card__body space-y-4">
            @if (! $configured)
                <p class="text-sm text-luxury-muted">
                    {{ __('Flight number saved. Live status appears once an AeroDataBox key is added.') }}
                    @if ($refreshable)
                        <a href="{{ route('admin.integrations.edit') }}" class="la-link">{{ __('Add key in Integrations') }}</a>
                    @endif
                </p>
            @elseif ($notFound || $f === [])
                <p class="text-sm text-luxury-muted">
                    {{ $booking->flight_checked_at
                        ? __('No live data for this flight on :date yet. Airlines usually publish it a few days before departure.', ['date' => $booking->pickup_datetime?->format('M d')])
                        : __('Live status will load closer to the pickup.') }}
                </p>
            @else
                <div class="lf__route">
                    <div>
                        <p class="lf__code">{{ $f['from']['code'] ?? '—' }}</p>
                        <p class="lf__city">{{ $f['from']['city'] ?? $f['from']['name'] ?? '' }}</p>
                    </div>
                    <div class="lf__path" aria-hidden="true"><span></span><x-icon name="plane" class="h-4 w-4" /><span></span></div>
                    <div class="text-end">
                        <p class="lf__code">{{ $f['to']['code'] ?? '—' }}</p>
                        <p class="lf__city">{{ $f['to']['city'] ?? $f['to']['name'] ?? '' }}</p>
                    </div>
                </div>

                <dl class="lf__grid">
                    <div>
                        <dt>{{ __('Scheduled arrival') }}</dt>
                        <dd>{{ $show($f['scheduled_arrival'] ?? null) ?? '—' }} <small>{{ $show($f['scheduled_arrival'] ?? null, 'M d') }}</small></dd>
                    </div>
                    <div>
                        <dt>{{ ! empty($f['landed_at']) ? __('Landed') : __('Expected') }}</dt>
                        <dd class="{{ $delay !== null && $delay > 15 ? 'text-amber-400' : 'text-luxury-gold' }}">{{ $show($landedOrExpected) ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('Delay') }}</dt>
                        <dd>
                            @if ($delay === null)
                                —
                            @elseif ($delay > 0)
                                {{ __('+:min min', ['min' => $delay]) }}
                            @elseif ($delay < 0)
                                {{ __(':min min early', ['min' => abs($delay)]) }}
                            @else
                                {{ __('On time') }}
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt>{{ __('Terminal / Gate') }}</dt>
                        <dd>{{ $f['terminal'] ?? '—' }} / {{ $f['gate'] ?? '—' }}</dd>
                    </div>
                    @if (! empty($f['baggage_belt']))
                        <div>
                            <dt>{{ __('Baggage belt') }}</dt>
                            <dd>{{ $f['baggage_belt'] }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($delay !== null && $delay > 15 && empty($f['landed_at']))
                    <p class="la-alert la-alert--info !mb-0 text-xs">{{ __('The flight is running late — plan the pickup around the expected time, not the booked one.') }}</p>
                @endif
            @endif

            <div class="lf__foot">
                <span>
                    @if ($booking->flight_checked_at)
                        {{ __('Updated :time', ['time' => $booking->flight_checked_at->diffForHumans()]) }} ·
                    @endif
                    {{ __('Times are local to the airport') }} · AeroDataBox
                </span>
                @if ($refreshable && $configured)
                    <form method="POST" action="{{ route('admin.bookings.flight-refresh', $booking) }}">
                        @csrf
                        <button type="submit" class="la-btn la-btn--secondary la-btn--xs">
                            <x-icon name="refresh" class="h-3.5 w-3.5" />
                            {{ __('Refresh') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endif
