{{--
    A year's, a month's or a day's stories: a year in months, each leading to its own page, a month in days, and a day
    as one list. In another order than the newest first, the groups would repeat, so it is one list then too.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $number = $page->pagination->current;
        $address = (string) $page->subject?->url;
        $parts = preg_match('#/\d{4}((?:/\d{2}){0,2})/?$#', $address, $m) === 1 ? substr_count($m[1], '/') : 2;
        $newest = ($page->sorts['current'] ?? 'newest') === 'newest';
        $pictures = array_filter($page->items, fn ($item) => $item->image !== null) !== [];
        $groups = [];
        foreach ($parts < 2 && $newest ? $page->items : [] as $item) {
            $day = \Illuminate\Support\Facades\Date::instance($item->published)->locale($language->locale);
            $key = $day->format($parts === 0 ? 'm' : 'd');
            $groups[$key] ??= ['name' => $day->isoFormat($parts === 0 ? 'MMMM' : 'MMM D'), 'items' => []];
            $groups[$key]['items'][] = $item;
        }
    @endphp
    <header class="page-head">
        @include('theme::partials.crumbs', ['crumbs' => $page->breadcrumbs])
        <h1 class="title">{{ $page->subject?->title }}@if ($number > 1)<span class="of">{{ $page->pagination->total === null ? __('Page :number', ['number' => $number]) : __('Page :number of :total', ['number' => $number, 'total' => $page->pagination->total]) }}</span>@endif</h1>
        @includeWhen($number === 1, 'theme::partials.tally', ['total' => $page->total])
        @include('theme::partials.sorts')
    </header>
    @if ($page->items === [])
        <p class="nothing">{{ __('Nothing here yet.') }}</p>
    @elseif ($groups === [])
        <div class="block">@include('theme::partials.small-rows', ['items' => $page->items, 'level' => 2, 'two' => true, 'ad' => true])</div>
    @else
        @foreach ($groups as $key => $group)
            <section class="when">
                <div class="when-head">
                    <h2>{{ $group['name'] }}</h2>
                    @if ($parts === 0)<a href="{{ rtrim($address, '/') }}/{{ $key }}{{ str_ends_with($address, '/') ? '/' : '' }}">{{ __('All of :month', ['month' => $group['name']]) }}</a>@endif
                </div>
                @include('theme::partials.small-rows', ['items' => $group['items'], 'level' => 3, 'dated' => $parts === 0, 'pictures' => $pictures])
            </section>
        @endforeach
        @include('theme::partials.ad', ['region' => 'ad-list'])
    @endif
    @include('theme::partials.pagination', ['pagination' => $page->pagination])
@endsection
