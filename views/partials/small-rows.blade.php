{{--
    Stories as small rows, given $items, $level and optionally $dated, $two, for two columns on a computer, $ad, to
    put the ad for lists halfway, and $pictures, when the page has other rows these must line up with. Used where a reader is looking for a story: later pages and dates.
--}}
@php
    $pictures ??= array_filter($items, fn ($item) => $item->image !== null) !== [];
    $half = ($ad ?? false) && count($items) > 5 ? intdiv(count($items) + 2, 4) * 2 : 0;
@endphp
<div class="small-rows{{ ($two ?? false) ? ' two' : '' }}">
    @foreach ($items as $item)
        @include('theme::partials.row', ['item' => $item, 'level' => $level, 'pictures' => $pictures, 'dated' => $dated ?? true])
        <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
        @if ($loop->iteration === $half && ! $loop->last)
            @include('theme::partials.ad', ['region' => 'ad-list'])
        @endif
    @endforeach
</div>
