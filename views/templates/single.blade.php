{{--
    An article: its title and byline, its picture, then the text in one column with an ad under it, and the most read between two ads beside it.
    The picture's place follows its shape. A wide, sharp one is as wide as the text; a square, portrait or small one
    sits beside the title; with none, the title stands alone.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        // One date: the updated one once a story has changed more than 7 days after it was published, else the published one.
        $isUpdated = ($themeSettings['show_updated_date'] ?? true) && $page->updated !== null && $page->updatedText !== null
            && $page->updated->getTimestamp() - $page->published->getTimestamp() > 7 * 86400;
        ob_start();
    @endphp
    @if ($page->lead !== null && $page->leadIsFeatured)<x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" />@endif
    @php
        $picture = trim((string) ob_get_clean());
        $size = fn (string $side): int => preg_match('/\b'.$side.'="(\d+)"/', $picture, $m) === 1 ? (int) $m[1] : 0;
        [$wide, $high] = [$size('width'), $size('height')];
        $shape = match (true) {
            $picture === '' => 'bare',
            $wide > 0 && $high > 0 && ($wide / $high < 1.25 || $wide < 640) => 'beside-title',
            default => 'wide',
        };
        $caption = $picture === '' ? '' : trim(($page->lead->caption ?? '').' '.($page->lead->credit ?? ''));
        $side = false;
    @endphp
    @regionHasContent('beside') @php($side = true) @endregionHasContent
    @regionHasContent('ad-beside-top') @php($side = true) @endregionHasContent
    @regionHasContent('ad-beside') @php($side = true) @endregionHasContent
    <article class="story {{ $shape }}{{ $side ? ' with-side' : '' }}">
        <header class="story-head">
            @include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs, 'whole' => false])
            @include('theme::partials.story-meta', ['kicker' => null, 'minutes' => $page->readingMinutes, 'article' => true])
            <x-teme::around-title where="before" />
            <h{{ $isFront ? 2 : 1 }} class="title" data-title>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
            <x-teme::around-title where="after" />
            @if (($page->standfirst ?? '') !== '')
                <p class="standfirst">{{ $page->standfirst }}</p>
            @endif
            <div class="byline">
                <p>
                    @include('theme::partials.authors', ['authors' => $page->authors])
                    <span><time datetime="{{ ($isUpdated ? $page->updated : $page->published)->format(DATE_ATOM) }}">{{ $isUpdated ? __('Updated :date', ['date' => $page->updatedText]) : $page->publishedText }}</time></span>
                </p>
                @includeWhen($themeSettings['show_share'] ?? true, 'theme::partials.share', ['title' => $page->title, 'url' => $page->url])
            </div>
        </header>
        @if ($picture !== '')
            <figure class="cover">{!! $picture !!}@if ($caption !== '')<figcaption>{{ $caption }}</figcaption>@endif</figure>
        @endif
        <div class="story-main">
            @include('theme::partials.field-list', ['fields' => $page->shownFields('before')])
            <div class="text">{!! $page->bodyHtml !!}</div>
            @include('theme::partials.field-list', ['fields' => $page->shownFields('after')])
            @if ($page->tags !== [])
                <ul class="tags" aria-label="{{ __('Tags') }}">@foreach ($page->tags as $tag)<li><a href="{{ $tag->url }}" rel="tag">{{ $tag->name }}</a></li>@endforeach</ul>
            @endif
            @include('theme::partials.ad', ['region' => 'ad-after'])
            @includeWhen($themeSettings['show_author_box'] ?? true, 'theme::partials.author-box', ['authors' => $page->authors])
            <x-teme::region name="after-content" />
            @include('theme::partials.comments', ['comments' => $page->comments])
        </div>
        @if ($side)
            <aside class="story-side" aria-label="{{ __('More to read') }}">
                @include('theme::partials.ad', ['region' => 'ad-beside-top'])
                <x-teme::region name="beside" />
                @include('theme::partials.ad', ['region' => 'ad-beside'])
            </aside>
        @endif
    </article>
    @if ($page->related !== [] && ($themeSettings['show_related'] ?? true))
        <section class="more" aria-labelledby="more-h">
            <h2 id="more-h">{{ __('Keep reading') }}</h2>
            <div class="grid">
                @foreach ($page->related as $entry)
                    @include('theme::partials.card', ['item' => $entry['item']])
                @endforeach
            </div>
        </section>
    @endif
@endsection
