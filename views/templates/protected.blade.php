{{-- An article or page behind a password: its title, core's line and core's form. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="story plain">
        <header class="page-head">
            <h1 class="title" id="page-h" tabindex="-1">{{ $page->title }}</h1>
            <p class="about">{{ $page->lead() }}</p>
        </header>
        <x-teme::password-form :page="$page" />
    </div>
@endsection
