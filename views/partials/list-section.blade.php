{{-- A section's first page, given $items: one large story with two beside it, then rows of three. --}}
@php
    $cover = count($items) > 2 && array_filter(array_slice($items, 0, 3), fn ($item) => $item->image !== null) !== [];
    $rest = $cover ? array_slice($items, 3) : $items;
@endphp
@if ($cover)
    <div class="cover-set">
        @include('theme::partials.feature', ['item' => $items[0], 'look' => 'cover-story', 'level' => 2, 'words' => true])
        <div class="cover-pair">
            @foreach (array_slice($items, 1, 2) as $item)
                @include('theme::partials.card', ['item' => $item, 'level' => 2])
            @endforeach
        </div>
    </div>
@endif
@if ($rest !== [])
    <div class="block">@include('theme::partials.stories', ['items' => $rest, 'level' => 2, 'turn' => 3])</div>
@endif
