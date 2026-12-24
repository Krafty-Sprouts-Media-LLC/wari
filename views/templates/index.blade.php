{{-- The floor every kind of page without a template of its own falls to. Any view model may land here, so it reads nothing from $page. --}}
@extends('theme::layouts.base')

@section('main')
    <header class="story-head">
        <h{{ $isFront ? 2 : 1 }} class="title">{{ __('This page is on its way') }}</h{{ $isFront ? 2 : 1 }}>
        <p class="standfirst">{{ __('Wari doesn’t draw this kind of page yet.') }}</p>
    </header>
@endsection
