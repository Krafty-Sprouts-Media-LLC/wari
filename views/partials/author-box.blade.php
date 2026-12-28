{{-- About each of an article's authors who has written a bio, given $authors: their picture or initials, their name, how their bio starts and a link to their page. --}}
@foreach ($authors as $author)
    @if (trim((string) ($author->bio ?? '')) !== '')
        <section class="author" aria-labelledby="author-{{ $loop->index }}">
            @include('theme::partials.face', ['person' => $author])
            <h2 id="author-{{ $loop->index }}">@if ($author->url !== '')<a href="{{ $author->url }}">{{ $author->name }}</a>@else{{ $author->name }}@endif</h2>
            <div class="author-words">
                @include('theme::partials.bio', ['bio' => $author->bio, 'most' => 240])
                @if ($author->url !== '')<a class="more-from" href="{{ $author->url }}">{{ __('More from :name', ['name' => $author->name]) }}</a>@endif
            </div>
        </section>
    @endif
@endforeach
