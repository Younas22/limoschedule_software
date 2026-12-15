@props(['section'])

@php $fields = $section->vision_mission; @endphp

@if ($fields['vision_body'] || $fields['mission_body'])
    <section class="ls-section ls-section--alt">
        <div class="ls-container ls-container--narrow">
            @if ($section->heading || $section->subheading)
                <x-section-head :eyebrow="__('What drives us')" :heading="$section->heading" :subheading="$section->subheading" />
            @endif

            <div class="ls-grid-2 {{ ($section->heading || $section->subheading) ? 'ls-section-body' : '' }}">
                @foreach ([['vision', 'body' => $fields['vision_body'], 'icon' => $fields['vision_icon'], 'title' => $fields['vision_title']], ['mission', 'body' => $fields['mission_body'], 'icon' => $fields['mission_icon'], 'title' => $fields['mission_title']]] as $block)
                    @continue(! $block['body'])
                    <div class="ls-panel ls-panel--accent">
                        <span class="ls-icon-badge"><x-icon :name="$block['icon']" class="h-5 w-5" /></span>
                        <h3 class="ls-panel__title">{{ __($block['title']) }}</h3>
                        <p class="ls-panel__text">{{ __($block['body']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
