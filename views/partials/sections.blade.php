{{--
    The site's sections, from the menu in the Side menu place. The one being read is marked: the page itself, a page
    under it, or the section an article belongs to, found from its breadcrumb trail. A section's own topics show while
    the reader is in it.
--}}
@php
    $path = fn (?string $url): string => rtrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
    $trail = array_filter(array_map(fn ($crumb): string => $path($crumb->url), array_slice($page->breadcrumbs ?? [], 1)));
    $here = function (array $item) use (&$here, $path, $trail): bool {
        if (($item['current'] ?? false) || (($item['url'] ?? null) !== null && in_array($path($item['url']), $trail, true))) {
            return true;
        }

        return array_filter($item['children'] ?? [], $here) !== [];
    };
@endphp
@if (($navigation['primary'] ?? []) !== [])
    <nav class="sections" aria-label="{{ __('Sections') }}">
        <p class="caption">{{ __('Sections') }}</p>
        <ul>
            @foreach ($navigation['primary'] as $item)
                @php($open = $here($item))
                <li>
                    @if (($item['url'] ?? null) !== null)
                        <a href="{{ $item['url'] }}"@if ($open) class="here"@endif @if ($item['current']) aria-current="page"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>@include('theme::partials.section-icon', ['label' => $item['label']])<span>{{ $item['label'] }}</span></a>
                    @else
                        <span class="heading">{{ $item['label'] }}</span>
                    @endif
                    @if (($item['children'] ?? []) !== [] && ($open || ($item['url'] ?? null) === null))
                        <ul>
                            @foreach ($item['children'] as $child)
                                @if (($child['url'] ?? null) !== null)
                                    <li><a href="{{ $child['url'] }}"@if ($here($child)) class="here"@endif @if ($child['current']) aria-current="page"@endif @if ($child['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $child['label'] }}</a></li>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>
@endif
