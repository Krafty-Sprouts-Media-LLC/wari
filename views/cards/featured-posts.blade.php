{{--
    A Featured posts card, given $heading, $items, $images and $region. On the front page its shape follows how many
    stories it holds: one is a band, two or three are a row, four or more open with a large one. With pictures switched
    off it is a numbered list, as for the most read. A named place on the front page keeps its own shape: every story in
    the wide place is a band, the most read are always a numbered list, and a row has no large story. Anywhere else it is
    a short list with small pictures.
    A heading that is the name of a story's section links to that section.
--}}
@php
    $front = str_starts_with((string) $region, 'front-');
    $images = $images && $region !== 'front-read';
    $many = count($items);
    $wide = $region === 'front-wide' && $images;
    $name = mb_strtolower(trim((string) $heading));
    $section = null;
    foreach ($front && $images && $many > 1 ? $items : [] as $item) {
        if ($item->kicker !== null && mb_strtolower($item->kicker->name) === $name) {
            $section = $item->kicker;
            break;
        }
    }
    $opener = $front && $images && ! $wide && ($many === 1 || ($many > 3 && ! str_starts_with($region, 'front-row-')) || ($many > 2 && $region === 'front-large')) ? $items[0] : null;
    $rest = match (true) {
        $wide => [],
        $opener === null => $items,
        default => array_slice($items, 1),
    };
    $pictures = array_filter($rest, fn ($item) => $item->image !== null) !== [];
    // Rows of three. One or two left over come first, as a wider row, so no row ends with a hole.
    $first = match (count($rest) % 3) {
        1 => min(4, count($rest)),
        2 => 2,
        default => 0,
    };
    $rows = array_filter([$first => array_slice($rest, 0, $first), 3 => array_slice($rest, $first)]);
@endphp
<section class="{{ $front ? 'block' : 'list' }}">
    @if ($heading !== null)
        @if ($front)
            <div class="block-head"><h2>{{ $heading }}</h2>@if ($section !== null)<a href="{{ $section->url }}">{{ __('All :section', ['section' => $section->name]) }}</a>@endif</div>
        @else
            <h2>{{ $heading }}</h2>
        @endif
    @endif
    @if ($front && $images)
        @foreach ($wide ? $items : [] as $item)
            @include('theme::partials.feature', ['item' => $item, 'look' => 'band', 'level' => $heading === null ? 2 : 3])
        @endforeach
        @if ($opener !== null)
            @include('theme::partials.feature', ['item' => $opener, 'look' => $many === 1 ? 'band' : 'opener', 'level' => $heading === null ? 2 : 3])
        @endif
        @foreach ($rows as $across => $row)
            <div class="grid across-{{ $across }}">
                @foreach ($row as $item)
                    @include('theme::partials.card', ['item' => $item, 'level' => $heading === null ? 2 : 3, 'pictures' => $pictures])
                @endforeach
            </div>
        @endforeach
    @elseif ($items !== [])
        <{{ $images ? 'ul' : 'ol' }}{!! $front ? ' class="ranked"' : '' !!}>
            @foreach ($items as $item)
                <li>@if ($images && $item->image !== null)<x-teme::image :id="$item->image->id" context="thumb" :decorative="true" />@endif<a href="{{ $item->url }}">{{ $item->title }}</a></li>
            @endforeach
        </{{ $images ? 'ul' : 'ol' }}>
    @endif
</section>
