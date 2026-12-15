@props(['section'])

@php $stats = $section->stats; @endphp

@if (! empty($stats))
    <section class="ls-section">
        <div class="ls-container ls-container--narrow">
            @if ($section->heading || $section->subheading)
                <x-section-head :eyebrow="__('In numbers')" :heading="$section->heading" :subheading="$section->subheading" class="mb-10" />
            @endif

            <div class="ls-stats" x-data="{ armed: false, visible: false }" x-init="armed = true" x-intersect.once="visible = true">
                @foreach ($stats as $stat)
                    <div class="ls-stat reveal-up delay-{{ ($loop->index % 6) + 1 }}" :class="{ 'reveal-armed': armed, 'is-visible': visible }"
                        x-data="statCounter({{ (int) ($stat['value'] ?? 0) }})" x-effect="visible && start()">
                        @if (! empty($stat['icon']))
                            <span class="ls-icon-badge"><x-icon :name="$stat['icon']" class="h-5 w-5" /></span>
                        @endif
                        {{-- Server-rendered final value so it's never blank without JS. --}}
                        <p class="ls-stat__value">
                            <span x-text="formatted">{{ number_format((int) ($stat['value'] ?? 0)) }}</span><span class="ls-accent">{{ $stat['suffix'] ?? '' }}</span>
                        </p>
                        @if (! empty($stat['label']))
                            <p class="ls-stat__label">{{ $stat['label'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<script>
    function statCounter(target) {
        return {
            current: 0,
            started: false,
            target,

            start() {
                if (this.started) return;
                this.started = true;

                if (!this.target) return;

                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    this.current = this.target;
                    return;
                }

                const duration = 1500;
                const startTime = performance.now();

                const tick = (now) => {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    this.current = Math.floor(eased * this.target);

                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        this.current = this.target;
                    }
                };

                requestAnimationFrame(tick);
            },

            get formatted() {
                return new Intl.NumberFormat().format(this.current);
            },
        };
    }
</script>
