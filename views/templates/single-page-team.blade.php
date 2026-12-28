{{-- The Team layout, chosen on a page: its title, its own words, then the people who write for the site. No ads, as on any page. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <article>
        <header class="page-head">
            @includeWhen(! $isFront, 'theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
            <x-teme::around-title where="before" />
            <h{{ $isFront ? 2 : 1 }} class="title" data-title>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
            <x-teme::around-title where="after" />
            @if (($page->standfirst ?? '') !== '')
                <p class="about">{{ $page->standfirst }}</p>
            @endif
        </header>
        @if (trim(strip_tags($page->bodyHtml, '<img><video><iframe>')) !== '')
            <div class="text team-text">{!! $page->bodyHtml !!}</div>
        @endif
        <x-teme::writers :limit="200" order="published" partial="partials.people" />
    </article>
@endsection
