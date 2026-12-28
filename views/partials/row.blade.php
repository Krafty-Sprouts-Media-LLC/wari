{{--
    A story in a list to read down, given $item, $level, $pictures and optionally $words, to show how it opens, and
    $dated, false where a heading already says the day: its picture, then its title, its writer and its date.
--}}
@php($says = ($words ?? false) ? trim((string) ($item->standfirst ?? (method_exists($item, 'opening') ? $item->opening() : ''))) : '')
<article class="row{{ ($pictures ?? true) ? '' : ' words' }}">
    @if ($pictures ?? true)
        @include('theme::partials.pic', ['item' => $item])
    @endif
    <div>
        @include('theme::partials.story-meta', ['kicker' => $item->kicker, 'minutes' => $item->readingMinutes])
        <h{{ $level ?? 2 }}><a href="{{ $item->url }}">{{ $item->title }}</a></h{{ $level ?? 2 }}>
        @if ($says !== '')<p class="snippet">{{ $says }}</p>@endif
        <p class="credit">@if ($item->authors !== [])<span>@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</span>@endif @if ($dated ?? true)<time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time>@endif</p>
    </div>
</article>
