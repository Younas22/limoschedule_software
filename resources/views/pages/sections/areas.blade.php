@props(['section'])

@php
    $areas = \App\Models\Area::active()->ordered()->get();
@endphp

@if ($areas->isNotEmpty())
    <section class="ls-section">
        <div class="ls-container ls-container--narrow">
            <x-section-head :eyebrow="__('Coverage')" :heading="$section->heading" :subheading="$section->subheading" />

            <div class="ls-section-body ls-areas" x-data="{ armed: false, visible: false }" x-init="armed = true" x-intersect.once="visible = true">
                @foreach ($areas as $area)
                    <a href="{{ route('areas.show', $area) }}" class="ls-area reveal-up delay-{{ ($loop->index % 6) + 1 }}"
                        :class="{ 'reveal-armed': armed, 'is-visible': visible }">
                        <span class="ls-area__icon"><x-icon name="map-pin" class="h-4 w-4" /></span>
                        <span class="ls-area__name">{{ $area->name }}</span>
                        <x-icon name="chevron-right" class="ls-area__arrow h-4 w-4" />
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
