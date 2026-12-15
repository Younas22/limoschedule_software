@props(['items'])

{{--
    $items: array<int, array{label: string, url: ?string}> — the last item
    is the current page. Slim dark bar used above pages that open with their
    own photo banner; renders the BreadcrumbList JSON-LD from the same data.
--}}

@if (! empty($items))
    <nav aria-label="{{ __('Breadcrumb') }}" class="ls-crumbs-bar theme-dark-scope">
        <div class="ls-container">
            <ol class="ls-crumbs">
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
        </div>
    </nav>

    <script type="application/ld+json">{!! json_encode(app(\App\Services\SchemaBuilder::class)->breadcrumbList($items), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
