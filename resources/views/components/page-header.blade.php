@props(['title', 'subtitle' => null, 'items' => []])

{{-- Inner-page header band: breadcrumbs + page title. Always dark
     (theme-dark-scope); styles in resources/css/limo-theme.css (.ls-pagehead). --}}
<header class="ls-pagehead theme-dark-scope">
    <div class="ls-container">
        @if (! empty($items))
            <ol class="ls-crumbs" aria-label="{{ __('Breadcrumb') }}">
                @foreach ($items as $item)
                    <li class="flex items-center gap-1.5">
                        @if (! $loop->first)
                            <x-icon name="chevron-right" class="h-3 w-3 shrink-0 rtl:rotate-180" />
                        @endif
                        @if (! $loop->last && ! empty($item['url']))
                            <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                        @else
                            <span aria-current="page">{{ $item['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
            <script type="application/ld+json">{!! json_encode(app(\App\Services\SchemaBuilder::class)->breadcrumbList($items), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif

        <h1 class="ls-pagehead__title">{{ $title }}</h1>

        @if ($subtitle)
            <p class="ls-pagehead__lead">{{ $subtitle }}</p>
        @endif

        {{ $slot }}
    </div>
</header>
