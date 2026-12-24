{{--
    The front page, and the posts page when the front page is a page of its own. Page 1 opens with the lead and three
    stories beside it (the pinned ones are the editor's picks; with none pinned, the next newest), then the blocks the
    owner sets up, then the latest stories, last because that list goes on. Later pages are the list alone.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $pinned = $page->featured !== [];
        $beside = match (true) {
            $page->lead === null => [],
            $pinned => $page->featured,
            default => array_slice($page->feed->items, 0, 3),
        };
        $stories = $pinned ? $page->feed->items : array_slice($page->feed->items, count($beside));
        $pictures = array_filter($stories, fn ($item) => $item->image !== null) !== [];
        $number = $page->feed->pagination->current;
        $title = $isFront ? __('Latest stories') : ($page->feed->subject?->title ?? __('Latest stories'));
    @endphp
    @if (! $isFront)
        <header class="story-head"><h1 class="title">{{ $title }}@if ($number > 1)<span class="of">{{ __('Page :number', ['number' => $number]) }}</span>@endif</h1></header>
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
            <x-teme::region name="front-sections" />
            @include('theme::partials.ad', ['region' => 'ad-front'])
        @endif
    @endif
    @if ($stories !== [])
        <section class="block latest"@if ($isFront) aria-labelledby="latest-h"@endif>
            @if ($isFront)
                <div class="block-head"><h2 id="latest-h">{{ $title }}@if ($number > 1)<span class="of">{{ __('Page :number', ['number' => $number]) }}</span>@endif</h2></div>
            @endif
            <div class="grid across-3">
                @foreach ($stories as $item)
                    @include('theme::partials.card', ['item' => $item, 'level' => $isFront ? 3 : 2, 'pictures' => $pictures])
                    <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @endforeach
            </div>
        </section>
    @elseif ($page->lead === null)
        <p class="nothing">{{ __('Nothing published yet.') }}</p>
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->feed->pagination])
@endsection
