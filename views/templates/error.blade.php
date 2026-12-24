{{-- Any error but "page not found". It reads only the error's number, so there is little to fail on. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    @php
        $code = $page->code ?? 500;
        [$title, $line] = match (true) {
            $code === 429 => [__('Too many requests'), __('Wait a minute, then try again.')],
            $code < 500 => [__('This page can’t be opened'), __('Go back and try again, or start from the front page.')],
            default => [__('This page isn’t working'), __('The problem is on our side. Try again in a few minutes.')],
        };
    @endphp
    <header class="page-head lost">
        <h1 class="title">{{ $title }}</h1>
        <p class="about">{{ $line }}</p>
        <p class="way-on"><a class="button" href="{{ $site->url }}">{{ __('Go to the front page') }}</a></p>
    </header>
@endsection
