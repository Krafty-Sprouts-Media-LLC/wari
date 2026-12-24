{{-- A page, such as About or Privacy: its title and its text in one column. No ads, writer, date or sharing. As the site's front page its title sits under the site's own name, and the front page's blocks follow it. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <article class="story plain">
        <header class="page-head">
            @includeWhen(! $isFront, 'theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
            <x-teme::around-title where="before" />
            <h{{ $isFront ? 2 : 1 }} class="title" data-title>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
            <x-teme::around-title where="after" />
            @if (($page->standfirst ?? '') !== '')
                <p class="about">{{ $page->standfirst }}</p>
            @endif
        </header>
        @if ($page->lead !== null && $page->leadIsFeatured)
            <figure class="cover"><x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" /></figure>
        @endif
        <div class="story-main">
            @include('theme::partials.field-list', ['fields' => $page->shownFields('before')])
            <div class="text">{!! $page->bodyHtml !!}</div>
            @include('theme::partials.field-list', ['fields' => $page->shownFields('after')])
            @include('theme::partials.comments', ['comments' => $page->comments])
        </div>
    </article>
    @if ($isFront)
        <x-teme::region name="front-sections" />
    @endif
@endsection
