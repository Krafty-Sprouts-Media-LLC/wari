{{-- The search: the field filled in, how many stories match, then each with the words that matched. --}}
@extends('theme::layouts.base')

@section('main')
    @php
        $search = $page->search;
        $asked = $search !== null && ! $search->empty;
        $count = fn (int $n): string => \Illuminate\Support\Number::format($n, locale: app()->getLocale());
        $pictures = array_filter($search?->results ?? [], fn ($result) => $result->item->image !== null) !== [];
        $half = count($search?->results ?? []) > 6 ? 5 : 0;
    @endphp
    <header class="page-head">
        @include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
        <h1 class="title">{{ __('Search') }}@if ($page->pagination->current > 1)<span class="of">{{ __('Page :number', ['number' => $page->pagination->current]) }}</span>@endif</h1>
        @include('theme::partials.seek', ['id' => 'page-search', 'value' => $search?->query ?? '', 'label' => __('Search articles')])
        @if (! $asked)
            <p class="found">{{ __('Type a word above to search every article.') }}</p>
        @elseif ($search->results !== [])
            <p class="found" role="status">{{ $search->totalCapped ? __('More than :count results for “:query”', ['count' => $count($search->total), 'query' => $search->query]) : ($search->total === 1 ? __('1 result for “:query”', ['query' => $search->query]) : __(':count results for “:query”', ['count' => $count($search->total), 'query' => $search->query])) }}</p>
        @endif
        @if ($asked && count($search->sections) > 1)
            <nav class="topics" aria-label="{{ __('Kinds of result') }}">
                <a href="{{ $search->allUrl }}"@if ($search->section === null) aria-current="page"@endif>{{ __('All') }}</a>
                @foreach ($search->sections as $kind)<a href="{{ $kind->url }}"@if ($kind->current) aria-current="page"@endif>{{ $kind->label }}</a>@endforeach
            </nav>
        @endif
    </header>
    @if ($asked && $search->results === [])
        <div class="nothing" role="status">
            <h2>{{ __('Nothing matches “:query”', ['query' => $search->query]) }}</h2>
            <p>{{ __('Check the spelling, or try a shorter or more general word.') }}</p>
        </div>
    @elseif ($asked)
        <div class="results">
            @foreach ($search->results as $result)
                @php($item = $result->item)
                <article class="result">
                    @if ($pictures)
                        @include('theme::partials.pic', ['item' => $item])
                    @endif
                    <div>
                        @include('theme::partials.story-meta', ['kicker' => $item->kicker, 'minutes' => $item->readingMinutes])
                        <h2><a href="{{ $item->url }}">{{ $item->title }}</a></h2>
                        @if (trim($result->snippetHtml) !== '')<p class="snippet">{!! $result->snippetHtml !!}</p>@endif
                        @if ($item->authors !== [])<p class="credit">@include('theme::partials.authors', ['authors' => $item->authors, 'plain' => true])</p>@endif
                    </div>
                </article>
                <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @if ($loop->iteration === $half)
                    @include('theme::partials.ad', ['region' => 'ad-list'])
                @endif
            @endforeach
        </div>
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->pagination])
@endsection
