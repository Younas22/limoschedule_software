@props(['section'])

@php
    $settings = $section->route_settings;
    $groups = \App\Models\RouteType::active()->ordered()->get()->map(fn ($routeType) => [
        'label' => $routeType->name,
        'routes' => \App\Models\PopularRoute::active()->ofType($routeType->id)->latest()->limit($settings['limit'])->get(),
    ])->filter(fn ($group) => $group['routes']->isNotEmpty())->values();
@endphp

@if ($groups->isNotEmpty())
    <section class="ls-section ls-section--alt">
        <div class="ls-container">
            <x-section-head :eyebrow="__('Popular Routes')" :heading="$section->heading" :subheading="$section->subheading" />

            <div class="ls-section-body">
                @foreach ($groups as $group)
                    <div class="ls-route-group">
                        <h3 class="ls-route-group__title">{{ __($group['label'].'s') }}</h3>
                        <div class="ls-grid-3">
                            @foreach ($group['routes'] as $route)
                                <x-route-card :route="$route" />
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
