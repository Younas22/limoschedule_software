@props(['section'])

@php
    $items = collect($section->faq_items)->values();
    $categories = $items->pluck('category')->filter()->unique()->values();
    $searchIndex = $items->map(fn ($item, $index) => [
        'index' => $index,
        'category' => $item['category'] ?? '',
        'haystack' => strtolower(($item['question'] ?? '').' '.strip_tags($item['answer'] ?? '')),
    ]);
@endphp

@if ($items->isNotEmpty())
    <section class="ls-section" x-data="faqAccordion({{ \Illuminate\Support\Js::from($searchIndex) }})">
        <div class="ls-container">
            <div class="ls-doc">
                @if ($section->heading || $section->subheading)
                    <x-section-head :eyebrow="__('Help centre')" :heading="$section->heading" :subheading="$section->subheading" />
                @endif

                <label class="ls-search mx-auto mt-8 block !w-full">
                    <x-icon name="search" class="ls-search__icon h-4 w-4" />
                    <input type="search" x-model="search" placeholder="{{ __('Search questions...') }}" aria-label="{{ __('Search questions...') }}">
                </label>

                @if ($categories->isNotEmpty())
                    <div class="ls-chips mt-4 justify-center">
                        <button type="button" @click="activeCategory = 'all'" class="ls-chip" :class="{ 'is-active': activeCategory === 'all' }">{{ __('All') }}</button>
                        @foreach ($categories as $category)
                            <button type="button" @click="activeCategory = {{ \Illuminate\Support\Js::from($category) }}" class="ls-chip"
                                :class="{ 'is-active': activeCategory === {{ \Illuminate\Support\Js::from($category) }} }">{{ $category }}</button>
                        @endforeach
                    </div>
                @endif

                <div class="mt-8 space-y-3">
                    @foreach ($items as $index => $item)
                        <div x-show="matches({{ $index }})" class="ls-faq-item" :class="{ 'is-open': open === {{ $index }} }">
                            <button type="button" @click="toggle({{ $index }})" class="ls-faq-item__q" :aria-expanded="open === {{ $index }}">
                                <span>
                                    {{ __($item['question'] ?? '') }}
                                    @if (! empty($item['category']))
                                        <span class="ls-tag ms-2 align-middle">{{ __($item['category']) }}</span>
                                    @endif
                                </span>
                                <span class="ls-faq-item__icon"><x-icon name="chevron-down" class="h-4 w-4" /></span>
                            </button>
                            <div x-show="open === {{ $index }}" x-cloak x-transition class="ls-faq-item__a">
                                {{ __($item['answer'] ?? '') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <p x-show="matchingCount() === 0" x-cloak class="mt-6 text-center text-sm text-luxury-muted">
                    {{ __('No questions match your search.') }}
                </p>
            </div>
        </div>
    </section>

    @php $faqSchema = app(\App\Services\SchemaBuilder::class)->faqPage($section->faq_items); @endphp
    @if ($faqSchema)
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endif

<script>
    function faqAccordion(index) {
        return {
            open: null,
            activeCategory: 'all',
            search: '',
            index,

            toggle(i) {
                this.open = this.open === i ? null : i;
            },

            matches(i) {
                const entry = this.index.find((v) => v.index === i);
                if (!entry) return false;

                const categoryOk = this.activeCategory === 'all' || entry.category === this.activeCategory;
                const searchOk = !this.search || entry.haystack.includes(this.search.toLowerCase());

                return categoryOk && searchOk;
            },

            matchingCount() {
                return this.index.filter((entry) => this.matches(entry.index)).length;
            },
        };
    }
</script>
