{{--
    The line above the page: today's date, and who publishes the site, which opens the list of its sister sites. The
    date is written by the reader's browser, because Teme keeps saved copies of pages. The publisher comes from the
    theme's settings and the sites from the menu in the Publisher line place. It opens with no script.
--}}
@php
    $publisher = trim((string) ($themeSettings['publisher'] ?? ''));
    $sisters = array_values(array_filter($navigation['network'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null));
    // On phones only the publisher's name shows, so the words around it are marked.
    [$before, $after] = array_pad(explode('|', __('A :name publication', ['name' => '|']), 2), 2, '');
    $own = $publisher === '' ? '' : '<span class="long">'.e($before).'</span><b>'.e($publisher).'</b><span class="long">'.e($after).'</span>';
@endphp
<div class="top-line">
    <span data-today></span>
    @if ($own !== '' && $sisters !== [])
        <details class="fold publisher">
            <summary><span>{!! $own !!}</span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
            <nav class="fold-body" aria-label="{{ __('Our publications') }}">
                <ul>
                    @foreach ($sisters as $item)
                        <li><a href="{{ $item['url'] }}"@if ($item['current']) aria-current="true"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </details>
    @elseif ($own !== '')
        <p>{!! $own !!}</p>
    @endif
</div>
