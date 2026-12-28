{{-- A writer's page: their picture or initials, their name and what they say of themselves, then their stories. --}}
@extends('theme::layouts.base')

@section('main')
    @php
        $writer = $page->subject;
        $number = $page->pagination->current;
        $first = $number === 1;
    @endphp
    <header class="page-head">
        @include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
        <div class="writer">
            @if ($writer->image !== null)
                <x-teme::image :id="$writer->image->id" context="avatar" :priority="true" :decorative="true" />
            @else
                @include('theme::partials.initials', ['name' => $writer->title])
            @endif
            <div>
                <h1 class="title">{{ $writer->title }}</h1>
                @if (($writer->role ?? '') !== '')<p class="role">{{ $writer->role }}</p>@endif
                @if ($first && ($writer->description ?? '') !== '')<p class="about">{!! preg_replace('#\bhttps?://[^\s<]*[^\s<.,;:!?)]#iu', '<a href="$0" rel="nofollow noopener">$0</a>', e($writer->description)) !!}</p>@endif
                @if ($first && ($writer->coverage ?? '') !== '')<p class="about">{{ $writer->coverage }}</p>@endif
                @if ($writer->links !== [])
                    <ul class="topics">@foreach ($writer->links as $link)<li><a href="{{ $link->url }}" rel="me noopener">{{ $link->label }}</a></li>@endforeach</ul>
                @endif
            </div>
        </div>
        @include('theme::partials.sorts')
    </header>
    @if ($page->items === [])
        <p class="nothing">{{ __('Nothing here yet.') }}</p>
    @else
        <section class="block" aria-labelledby="stories-h">
            <div class="block-head"><h2 id="stories-h">{{ __('Articles by :name', ['name' => $writer->title]) }}@if (! $first)<span class="of">{{ __('Page :number', ['number' => $number]) }}</span>@endif</h2></div>
            @include('theme::partials.stories', ['items' => $page->items, 'level' => 3, 'plain' => true])
        </section>
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->pagination])
@endsection
