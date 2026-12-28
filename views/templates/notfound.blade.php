{{-- Nothing at this address: said plainly, with a search and three of the newest stories. No ads. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <header class="page-head lost">
        <h1 class="title">{{ __('We can’t find that page') }}</h1>
        <p class="about">{{ __('The address may be wrong, or the article may have moved. Search for it, or pick a section from the menu.') }}</p>
        @include('theme::partials.seek', ['id' => 'lost-search', 'value' => '', 'label' => __('What were you looking for?')])
    </header>
    @php($stories = array_slice($page->latest, 0, 3))
    @if ($stories !== [])
        <section class="block" aria-labelledby="try-h">
            <div class="block-head"><h2 id="try-h">{{ __('Try one of these') }}</h2><a href="{{ $site->url }}">{{ __('Go to the front page') }}</a></div>
            @include('theme::partials.stories', ['items' => $stories, 'level' => 3])
        </section>
    @endif
@endsection
