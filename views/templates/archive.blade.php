{{--
    A list of stories. Its shape follows what it is about: a section, or a type's own page, opens with three stories; a
    topic inside a section opens with one; a tag is a list to read down. Later pages are small rows, for finding a story.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $subject = $page->subject;
        $title = $page->heading ?? $subject?->title ?? '';
        $number = $page->pagination->current;
        $first = $number === 1;
        $term = $subject?->kind === 'term';
        $up = $subject?->parent;
        $topics = $subject?->children ?? [];
        $tag = $term && $up === null && $topics === [] && $subject->taxonomy !== 'category';
        // In a section, a story names its topic; in a topic, nothing. Read by story-meta.
        $named = $term && ! $tag ? array_map(fn ($topic) => $topic->url, $topics) : null;
        $few = $first && $page->pagination->next === null && count($page->items) < 4;
        $count = fn ($topic) => method_exists($topic, 'count') ? $topic->count() : 0;
    @endphp
    <header class="page-head{{ $first || $tag ? '' : ' later' }}">
        @include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
        <h1 class="title">{{ $title }}@if (! $first)<span class="of">{{ $page->pagination->total === null ? __('Page :number', ['number' => $number]) : __('Page :number of :total', ['number' => $number, 'total' => $page->pagination->total]) }}</span>@endif</h1>
        @if ($first && $page->introHtml !== null)
            <div class="about">{!! $page->introHtml !!}</div>
        @elseif ($first && ($subject?->description ?? '') !== '')
            <p class="about">{{ $subject->description }}</p>
        @endif
        @includeWhen($tag && $first, 'theme::partials.tally', ['total' => $page->total])
        @if ($first && ($up !== null || $topics !== []))
            <nav class="topics" aria-label="{{ __('Topics') }}">
                @if ($up !== null)<a href="{{ $up->url }}">{{ __('All :section', ['section' => $up->name]) }}</a>@endif
                <a href="{{ $subject->url }}" aria-current="page">{{ $up === null ? __('All') : $title }}@if ($up !== null && ($page->total ?? 0) > 0)<small>{{ number_format($page->total) }}</small>@endif</a>
                @foreach ($topics as $topic)<a href="{{ $topic->url }}">{{ $topic->name }}@if (($stories = $count($topic)) > 0)<small>{{ number_format($stories) }}</small>@endif</a>@endforeach
            </nav>
        @endif
        @include('theme::partials.sorts')
    </header>
    @if ($page->items === [])
        <p class="nothing">{{ __('Nothing here yet.') }}</p>
    @elseif ($tag)
        @include('theme::partials.list-tag', ['items' => $page->items])
    @elseif (! $first)
        <div class="block">@include('theme::partials.small-rows', ['items' => $page->items, 'level' => 2, 'two' => true, 'ad' => true])</div>
    @elseif ($up !== null)
        @include('theme::partials.list-topic', ['items' => $page->items])
    @else
        @include('theme::partials.list-section', ['items' => $page->items])
    @endif
    @if ($few)
        <x-teme::items type="post" :limit="6" partial="partials.newest" :not="array_map(fn ($item) => $item->url, $page->items)" />
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->pagination])
@endsection
