@props(['section'])

@php
    $settings = $section->fleet_settings;
    $vehicles = \App\Models\Vehicle::active()->with(['category', 'images'])
        ->when($settings['category_id'], fn ($q) => $q->where('vehicle_category_id', $settings['category_id']))
        ->latest()->limit($settings['limit'])->get();
    $categories = \App\Models\VehicleCategory::active()->ordered()->get()
        ->filter(fn ($category) => $vehicles->contains('vehicle_category_id', $category->id))
        ->values();
    $searchIndex = $vehicles->map(fn ($vehicle) => [
        'id' => $vehicle->id,
        'category' => (string) $vehicle->vehicle_category_id,
        'haystack' => strtolower($vehicle->name.' '.$vehicle->brand.' '.$vehicle->model),
    ]);
    // A handful of vehicles don't fill a slider row — a scroll-snap slider
    // with working arrows needs enough cards to actually scroll past. Below
    // that, a centered wrap layout looks intentional instead of sparse. With
    // only 1-2 vehicles (a single-car operator), a full-width wide card with
    // the image on one side and details on the other reads better than a
    // small narrow card floating alone on a wide screen.
    $vehicleCount = $vehicles->count();
    $layout = $vehicleCount > 3 ? 'slider' : ($vehicleCount <= 2 ? 'wide' : 'grid');
    // Written out in full so Tailwind's build-time class scanner (which only
    // matches literal text, not interpolated strings) picks these up.
    $wideColSpanClass = $vehicleCount === 1 ? 'lg:col-span-12' : 'lg:col-span-6';
@endphp

@if ($vehicles->isNotEmpty())
    <section class="ls-section" x-data="fleetShowcase({{ \Illuminate\Support\Js::from($searchIndex) }})">
        <div class="ls-container">
            <div class="ls-section-head--split">
                <x-section-head :eyebrow="__('Our Fleet')" :heading="$section->heading" :subheading="$section->subheading" align="start" class="max-w-2xl" />

                @if ($layout === 'slider')
                    <div class="ls-arrows">
                        <button type="button" @click="scrollPrev" aria-label="{{ __('Previous') }}" class="ls-arrow">
                            <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-180" />
                        </button>
                        <button type="button" @click="scrollNext" aria-label="{{ __('Next') }}" class="ls-arrow">
                            <x-icon name="chevron-right" class="h-4 w-4 rtl:rotate-180" />
                        </button>
                    </div>
                @endif
            </div>

            {{-- Filter + Search --}}
            <div class="ls-toolbar">
                <div class="ls-chips">
                    <button type="button" @click="activeCategory = 'all'" class="ls-chip" :class="{ 'is-active': activeCategory === 'all' }">
                        {{ __('All vehicles') }}
                    </button>
                    @foreach ($categories as $category)
                        <button type="button" @click="activeCategory = '{{ $category->id }}'" class="ls-chip" :class="{ 'is-active': activeCategory === '{{ $category->id }}' }">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <label class="ls-search">
                    <x-icon name="search" class="ls-search__icon h-4 w-4" />
                    <input type="search" x-model="search" placeholder="{{ __('Search vehicles...') }}" aria-label="{{ __('Search vehicles...') }}">
                </label>
            </div>

            @if ($layout === 'slider')
                <div x-ref="slider" class="ls-slider mt-8">
                    @foreach ($vehicles as $vehicle)
                        <div x-show="matches({{ $vehicle->id }})">
                            <x-vehicle-card :vehicle="$vehicle" />
                        </div>
                    @endforeach
                </div>
            @elseif ($layout === 'wide')
                <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-12">
                    @foreach ($vehicles as $vehicle)
                        <div class="{{ $wideColSpanClass }}" x-show="matches({{ $vehicle->id }})">
                            <x-vehicle-card :vehicle="$vehicle" :wide="true" />
                        </div>
                    @endforeach
                </div>
            @else
                <div class="ls-grid-3 mt-8">
                    @foreach ($vehicles as $vehicle)
                        <div x-show="matches({{ $vehicle->id }})">
                            <x-vehicle-card :vehicle="$vehicle" />
                        </div>
                    @endforeach
                </div>
            @endif

            <p x-show="matchingCount() === 0" x-cloak class="mt-6 text-center text-sm text-luxury-muted">
                {{ __('No vehicles match your search.') }}
            </p>
        </div>
    </section>
@endif

<script>
    function fleetShowcase(index) {
        return {
            activeCategory: 'all',
            search: '',
            index,

            matches(id) {
                const entry = this.index.find((v) => v.id === id);
                if (!entry) return false;

                const categoryOk = this.activeCategory === 'all' || entry.category === this.activeCategory;
                const searchOk = !this.search || entry.haystack.includes(this.search.toLowerCase());

                return categoryOk && searchOk;
            },

            matchingCount() {
                return this.index.filter((entry) => this.matches(entry.id)).length;
            },

            // Slider scrolling assumes LTR reading order (native touch swipe
            // works correctly in RTL too — only these desktop arrow buttons
            // are LTR-oriented).
            scrollPrev() {
                this.$refs.slider.scrollBy({ left: -360, behavior: 'smooth' });
            },
            scrollNext() {
                this.$refs.slider.scrollBy({ left: 360, behavior: 'smooth' });
            },
        };
    }
</script>
