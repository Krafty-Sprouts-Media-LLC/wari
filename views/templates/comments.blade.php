{{-- A later page of an article's comments: the article linked, then the thread and the form. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="story plain">
        <header class="page-head">
            <h1 class="title small">{{ __('Comments on “:title”', ['title' => $page->title]) }}<span class="of">{{ __('Page :number', ['number' => $page->comments->current]) }}</span></h1>
            <p class="about"><a href="{{ $page->url }}">{{ __('Read the article') }}</a></p>
        </header>
        @include('theme::partials.comments', ['comments' => $page->comments])
    </div>
@endsection
