{{--
    An article: its title and byline, its picture, then the text in one column with the most read and an ad beside it.
    The picture's place follows its shape. A wide, sharp one is as wide as the text; a square, portrait or small one
    sits beside the title; with none, the title stands alone.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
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
    @regionHasContent('ad-beside') @php($side = true) @endregionHasContent
    <article class="story {{ $shape }}{{ $side ? ' with-side' : '' }}">
        <header class="story-head">
            @if (count($page->breadcrumbs ?? []) > 1)
                <nav class="crumbs" aria-label="{{ __('Breadcrumb') }}">
                    <ol>@foreach (array_slice($page->breadcrumbs, 0, -1) as $crumb)<li><a href="{{ $crumb->url }}">{{ $crumb->name }}</a></li>@endforeach</ol>
                </nav>
            @endif
            @include('theme::partials.story-meta', ['kicker' => null, 'minutes' => $page->readingMinutes])
            <x-teme::around-title where="before" />
            <h{{ $isFront ? 2 : 1 }} class="title" data-title>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
            <x-teme::around-title where="after" />
            @if (($page->standfirst ?? '') !== '')
                <p class="standfirst">{{ $page->standfirst }}</p>
            @endif
            <div class="byline">
                <p>
                    @include('theme::partials.authors', ['authors' => $page->authors])
                    <span><time datetime="{{ $page->published->format(DATE_ATOM) }}">{{ $page->publishedText }}</time>@if ($page->updatedText !== null && $page->updated !== null), {{ __('updated') }} <time datetime="{{ $page->updated->format(DATE_ATOM) }}">{{ $page->updatedText }}</time>@endif</span>
                </p>
                @include('theme::partials.share', ['title' => $page->title, 'url' => $page->url])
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
            @include('theme::partials.author-box', ['authors' => $page->authors])
            <x-teme::region name="after-content" />
        </div>
        @if ($side)
            <aside class="story-side" aria-label="{{ __('More to read') }}">
                <x-teme::region name="beside" />
                @include('theme::partials.ad', ['region' => 'ad-beside'])
            </aside>
        @endif
    </article>
    @if ($page->related !== [])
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
