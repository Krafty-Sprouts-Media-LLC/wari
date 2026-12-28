{{-- A topic's first page, given $items: one wide story, a row of three, the ad for lists, then rows of four. Numbers that don't make whole rows go to the ordinary list. --}}
@php
    $rest = array_slice($items, 1);
    $threes = [0, 9, 6, 3][count($rest) % 4];
    $even = $rest !== [] && count($rest) >= $threes;
    $pictures = array_filter($rest, fn ($item) => $item->image !== null) !== [];
@endphp
<div class="block topic-list">
    @include('theme::partials.feature', ['item' => $items[0], 'look' => 'opener', 'level' => 2, 'signed' => true, 'words' => true, 'first' => true])
    @if (! $even && $rest !== [])
        @include('theme::partials.stories', ['items' => $rest, 'level' => 2])
    @elseif ($even)
        @foreach (['across-3' => array_slice($rest, 0, $threes), 'across-4' => array_slice($rest, $threes)] as $across => $row)
            @if ($row !== [])
                @if ($across === 'across-4' && $threes > 0)
                    @include('theme::partials.ad', ['region' => 'ad-list'])
                @endif
                <div class="grid {{ $across }}">
                    @foreach ($row as $item)
                        @include('theme::partials.card', ['item' => $item, 'level' => 2, 'pictures' => $pictures])
                        <x-teme::between-items :after="$loop->iteration + ($across === 'across-4' ? $threes : 0)" :last="$loop->last && ($across === 'across-4' || count($rest) === $threes)" />
                    @endforeach
                </div>
            @endif
        @endforeach
    @endif
</div>
