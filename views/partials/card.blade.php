{{-- A story in a grid, given $item and optionally $level, $pictures, $within and $plain. Its picture is cropped to the card's shape; one with no picture shows its section's icon on a plain block, so the grid stays even; when no story in the grid has one, $pictures is false and the blocks are left out. Inside a section, $within is its address and its name isn't said again; $plain leaves out the writer. --}}
<article class="card{{ ($pictures ?? true) ? '' : ' words' }}">
    @if ($pictures ?? true)
        @include('theme::partials.pic', ['item' => $item])
    @endif
    <div>
        @include('theme::partials.story-meta', ['kicker' => $item->kicker?->url === ($within ?? '') ? null : $item->kicker, 'minutes' => $item->readingMinutes])
        <h{{ $level ?? 3 }}><a href="{{ $item->url }}">{{ $item->title }}</a></h{{ $level ?? 3 }}>
        @if ($item->authors !== [] && ! ($plain ?? false))
            <p class="credit">@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</p>
        @endif
    </div>
</article>
