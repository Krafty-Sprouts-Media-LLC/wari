{{--
    The front page, and the posts page when the front page is a page of its own. Page 1 opens with the lead and three
    stories beside it (the pinned ones are the editor's picks; with none pinned, the next newest), then the parts the
    owner fills, then the latest stories, last because that list goes on. Later pages are the list alone. With the
    stories beside the lead switched off, they join the latest stories, so none is lost.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $pinned = $page->featured !== [];
        $beside = match (true) {
            $page->lead === null || ! ($themeSettings['show_front_picks'] ?? true) => [],
            $pinned => $page->featured,
            default => array_slice($page->feed->items, 0, 3),
        };
        $stories = match (true) {
            ! $pinned => array_slice($page->feed->items, count($beside)),
            $beside === [] => [...$page->featured, ...$page->feed->items],
            default => $page->feed->items,
        };
        $number = $page->feed->pagination->current;
        $title = $isFront ? __('Latest articles') : ($page->feed->subject?->title ?? __('Latest articles'));
    @endphp
    @if (! $isFront)
        <header class="story-head">@include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])<h1 class="title">{{ $title }}@if ($number > 1)<span class="of">{{ __('Page :number', ['number' => $number]) }}</span>@endif</h1></header>
    @endif
    @if ($page->lead !== null)
        <div class="opening{{ $beside === [] ? ' alone' : '' }}">
            @include('theme::partials.feature', ['item' => $page->lead, 'look' => 'lead', 'level' => 2])
            @if ($beside !== [])
                <section class="picks" aria-labelledby="picks-h">
                    <h2 id="picks-h">{{ $pinned ? __('The editor’s picks') : __('Also new') }}</h2>
                    @foreach ($beside as $item)
                        <article class="pick">
                            <div>
                                @include('theme::partials.story-meta', ['kicker' => $item->kicker, 'minutes' => $item->readingMinutes])
                                <h3><a href="{{ $item->url }}">{{ $item->title }}</a></h3>
                            </div>
                            @if ($item->image !== null)<x-teme::image :id="$item->image->id" context="thumb" :decorative="true" />@endif
                        </article>
                    @endforeach
                </section>
            @endif
        </div>
        @if ($isFront)
            @include('theme::partials.front-blocks')
            @include('theme::partials.ad', ['region' => 'ad-front'])
        @endif
    @endif
    @if ($stories !== [])
        <section class="block latest"@if ($isFront) aria-labelledby="latest-h"@endif>
            @if ($isFront)
                <div class="block-head"><h2 id="latest-h">{{ $title }}@if ($number > 1)<span class="of">{{ __('Page :number', ['number' => $number]) }}</span>@endif</h2></div>
            @endif
            @if ($number > 1)
                @include('theme::partials.small-rows', ['items' => $stories, 'level' => $isFront ? 3 : 2, 'two' => true, 'ad' => true])
            @else
                @include('theme::partials.stories', ['items' => $stories, 'level' => $isFront ? 3 : 2])
            @endif
        </section>
    @elseif ($page->lead === null)
        <p class="nothing">{{ __('Nothing published yet.') }}</p>
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->feed->pagination])
@endsection
