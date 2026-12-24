{{-- The floor every kind of page without a template of its own falls to; with this theme's templates, none does. Any view model may land here, so it reads nothing from $page. --}}
@extends('theme::layouts.base')

@section('main')
    <p class="nothing">{{ __('This page has no template of its own.') }}</p>
@endsection
