{{--
    One story shown large, given $item, $look and optionally $level, $within (see card) and $signed, to
    name its writer and date, $words, to show how the story opens when nobody wrote a summary, and $first, for a picture
    at the top of its page. `lead` is the front page's first story, with its
    writer and date; `band` fills a coloured block; `opener` starts a section; `cover-story` is a section page's first. With no picture the words take the width.
--}}
<article class="feature {{ $look }}{{ $item->image === null ? ' no-pic' : '' }}">
    @if ($item->image !== null)
        <div class="pic"><x-teme::image :id="$item->image->id" context="feature" :priority="in_array($look, ['lead', 'cover-story'], true) || ($first ?? false)" :decorative="true" /></div>
    @endif
    <div class="feature-words">
        @include('theme::partials.story-meta', ['kicker' => $item->kicker?->url === ($within ?? '') ? null : $item->kicker, 'minutes' => $item->readingMinutes])
        <h{{ $level ?? 3 }}><a href="{{ $item->url }}">{{ $item->title }}</a></h{{ $level ?? 3 }}>
        @php($says = trim((string) ($item->standfirst ?? (($words ?? false) && method_exists($item, 'opening') ? $item->opening() : ''))))
        @if ($says !== '')
            <p class="deck">{{ $says }}</p>
        @endif
        @if ($look === 'lead' || $look === 'cover-story')
            <p class="credit">@if ($item->authors !== [])<span>@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</span>@endif<time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
        @elseif ($signed ?? false)
            <p class="credit">@if ($item->authors !== [])<span>@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</span>@endif <time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
        @else
            <span class="go" aria-hidden="true">{{ __('Read the article') }}</span>
        @endif
    </div>
</article>
