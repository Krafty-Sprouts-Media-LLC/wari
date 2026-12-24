{{-- A story in a grid, given $item and optionally $level. Its picture is cropped to the card's shape; one with no picture shows its section's icon on a plain block, so the grid stays even. --}}
<article class="card">
    <div class="pic{{ $item->image === null ? ' none' : '' }}">@if ($item->image !== null)<x-teme::image :id="$item->image->id" context="card" :decorative="true" />@else @include('theme::partials.section-icon', ['label' => (string) $item->kicker?->name]) @endif</div>
    <div>
        @include('theme::partials.story-meta', ['kicker' => $item->kicker, 'minutes' => $item->readingMinutes])
        <h{{ $level ?? 3 }}><a href="{{ $item->url }}">{{ $item->title }}</a></h{{ $level ?? 3 }}>
        @if ($item->authors !== [])
            <p class="credit">@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</p>
        @endif
    </div>
</article>
