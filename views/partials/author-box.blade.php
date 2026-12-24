{{-- About each of an article's authors who has written a bio, given $authors: their picture or initials, their name and their words. --}}
@foreach ($authors as $author)
    @if (($author->bio ?? '') !== '')
        <section class="author" aria-labelledby="author-{{ $loop->index }}">
            @if ($author->picture !== null)
                <img src="{{ $author->picture['url'] }}" alt="" width="64" height="64" loading="lazy">
            @else
                @include('theme::partials.initials', ['name' => $author->name])
            @endif
            <div>
                <h2 id="author-{{ $loop->index }}">@if ($author->url !== '')<a href="{{ $author->url }}">{{ $author->name }}</a>@else{{ $author->name }}@endif</h2>
                <p>{{ $author->bio }}</p>
            </div>
        </section>
    @endif
@endforeach
