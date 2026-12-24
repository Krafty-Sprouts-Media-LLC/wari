{{--
    A list of stories: a section, a tag, a date or a type's own page. Its name and what it is about, a section's topics,
    then one large story and the rest in rows. Later pages are the rows alone.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $subject = $page->subject;
        $title = $page->heading ?? $subject?->title ?? '';
        $number = $page->pagination->current;
        $opener = $number === 1 && count($page->items) > 3 ? $page->items[0] : null;
        $within = $subject?->kind === 'term' ? $subject->url : null;
        $up = $subject?->parent;
        $topics = $subject?->children ?? [];
    @endphp
    <header class="page-head">
        @include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
        <h1 class="title">{{ $title }}@if ($number > 1)<span class="of">{{ __('Page :number', ['number' => $number]) }}</span>@endif</h1>
        @if ($number === 1 && $page->introHtml !== null)
            <div class="about">{!! $page->introHtml !!}</div>
        @elseif ($number === 1 && ($subject?->description ?? '') !== '')
            <p class="about">{{ $subject->description }}</p>
        @endif
        @if ($up !== null || $topics !== [])
            <nav class="topics" aria-label="{{ __('Topics') }}">
                @if ($up !== null)<a href="{{ $up->url }}">{{ __('All :section', ['section' => $up->name]) }}</a>@endif
                <a href="{{ $subject->url }}" aria-current="page">{{ $up === null ? __('All') : $title }}</a>
                @foreach ($topics as $topic)<a href="{{ $topic->url }}">{{ $topic->name }}</a>@endforeach
            </nav>
        @endif
        @include('theme::partials.sorts')
    </header>
    @if ($page->items === [])
        <p class="nothing">{{ __('Nothing here yet.') }}</p>
    @else
        <div class="block">
            @if ($opener !== null)
                @include('theme::partials.feature', ['item' => $opener, 'look' => 'opener', 'level' => 2, 'within' => $within, 'signed' => true])
            @endif
            @include('theme::partials.stories', ['items' => $opener === null ? $page->items : array_slice($page->items, 1), 'level' => 2, 'within' => $within])
        </div>
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->pagination])
@endsection
