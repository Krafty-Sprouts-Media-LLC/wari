{{--
    One story shown large, given $item, $look and optionally $level, $within (see card) and $signed, to
    name its writer. `lead` is the front page's first story, with its
    writer and date; `band` fills a coloured block; `opener` starts a section. With no picture the words take the width.
--}}
<article class="feature {{ $look }}{{ $item->image === null ? ' no-pic' : '' }}">
    @if ($item->image !== null)
        <div class="pic"><x-teme::image :id="$item->image->id" context="feature" :priority="$look === 'lead'" :decorative="true" /></div>
    @endif
    <div class="feature-words">
        @include('theme::partials.story-meta', ['kicker' => $item->kicker?->url === ($within ?? '') ? null : $item->kicker, 'minutes' => $item->readingMinutes])
        <h{{ $level ?? 3 }}><a href="{{ $item->url }}">{{ $item->title }}</a></h{{ $level ?? 3 }}>
        @if (($item->standfirst ?? '') !== '')
            <p class="deck">{{ $item->standfirst }}</p>
        @endif
        @if ($look === 'lead')
            <p class="credit">@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])<time datetime="{{ $item->published->format(DATE_ATOM) }}">{{ $item->publishedText }}</time></p>
        @elseif ($signed ?? false)
            @if ($item->authors !== [])<p class="credit">@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</p>@endif
        @else
            <span class="go" aria-hidden="true">{{ __('Read the story') }}</span>
        @endif
    </div>
</article>
