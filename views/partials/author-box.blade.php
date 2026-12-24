{{-- About each of an article's authors who has written a bio, given $authors: their picture or initials, their name and their words. --}}
@foreach ($authors as $author)
    @if (($author->bio ?? '') !== '')
        <section class="author" aria-labelledby="author-{{ $loop->index }}">
            @if ($author->picture !== null)
                <img src="{{ $author->picture['url'] }}" alt="" width="64" height="64" loading="lazy">
            @else
                <span class="initials" aria-hidden="true">{{ mb_strtoupper(implode('', array_map(fn (string $word): string => mb_substr($word, 0, 1), array_slice(preg_split('/\s+/u', trim($author->name)) ?: [], 0, 2)))) }}</span>
            @endif
            <div>
                <h2 id="author-{{ $loop->index }}">@if ($author->url !== '')<a href="{{ $author->url }}">{{ $author->name }}</a>@else{{ $author->name }}@endif</h2>
                <p>{{ $author->bio }}</p>
            </div>
        </section>
    @endif
@endforeach
