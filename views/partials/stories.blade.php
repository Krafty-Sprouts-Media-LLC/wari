{{--
    A list's stories in rows of three, given $items, $level (their headings') and optionally $within, the address of the
    section they are all in, and $plain, to leave out their writer, and $turn, after how many stories the ad comes when they do divide by three (6). When the number doesn't divide by three, the first
    row is wider: two or four stories. The ad for lists follows the first rows, when more stories come after it.
--}}
@php
    $pictures = array_filter($items, fn ($item) => $item->image !== null) !== [];
    $first = count($items) < 3 ? count($items) : [0, 4, 2][count($items) % 3];
    $rows = array_filter([
        'across-'.max(2, $first) => array_slice($items, 0, $first),
        'across-3' => array_slice($items, $first, $first === 0 ? ($turn ?? 6) : 3),
        'across-3 after' => array_slice($items, $first === 0 ? ($turn ?? 6) : $first + 3),
    ]);
    $shown = 0;
@endphp
@foreach ($rows as $across => $row)
    @if ($across === 'across-3 after')
        @include('theme::partials.ad', ['region' => 'ad-list'])
    @endif
    <div class="grid {{ $across }}">
        @foreach ($row as $item)
            @php($shown++)
            @include('theme::partials.card', ['item' => $item, 'level' => $level, 'pictures' => $pictures, 'within' => $within ?? null, 'plain' => $plain ?? false])
            <x-teme::between-items :after="$shown" :last="$shown === count($items)" />
        @endforeach
    </div>
@endforeach
