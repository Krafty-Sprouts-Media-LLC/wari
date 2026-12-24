{{-- A Featured posts card, given $heading, $items and $images: small pictures beside the titles, or, with pictures switched off, a numbered list, as for the most read. --}}
<section class="list">
    @if ($heading !== null)
        <h2>{{ $heading }}</h2>
    @endif
    @if ($items !== [])
        <{{ $images ? 'ul' : 'ol' }}>
            @foreach ($items as $item)
                <li>@if ($images && $item->image !== null)<x-teme::image :id="$item->image->id" context="thumb" :decorative="true" />@endif<a href="{{ $item->url }}">{{ $item->title }}</a></li>
            @endforeach
        </{{ $images ? 'ul' : 'ol' }}>
    @endif
</section>
