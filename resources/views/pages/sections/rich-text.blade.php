@props(['section', 'page' => null])

{{-- Long-form admin content (About story, legal pages). Typography: .ls-prose in limo-theme.css. --}}
<section class="ls-section">
    <div class="ls-container">
        <div class="ls-doc">
            @if ($section->heading && ! ($page && strcasecmp(trim(__($section->heading)), trim(__($page->name))) === 0))
                <x-section-head :heading="$section->heading" align="start" class="mb-8" />
            @endif
            <div class="ls-prose">
                {!! __($section->body) !!}
            </div>
        </div>
    </div>
</section>
