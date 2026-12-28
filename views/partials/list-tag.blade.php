{{-- A tag's stories, given $items: a list to read down, with the right column's ads beside it on a computer, then the ad for lists. --}}
@php
    $pictures = array_filter($items, fn ($item) => $item->image !== null) !== [];
    $side = false;
@endphp
@regionHasContent('ad-beside-top') @php($side = true) @endregionHasContent
@regionHasContent('ad-beside') @php($side = true) @endregionHasContent
@php($side = $side && count($items) > 3)
<div class="tag-list{{ $side ? ' with-ads' : '' }}">
    <div class="rows">
        @foreach ($items as $item)
            @include('theme::partials.row', ['item' => $item, 'level' => 2, 'pictures' => $pictures, 'words' => true])
            <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
        @endforeach
    </div>
    @if ($side)
        <aside class="list-side" aria-label="{{ __('Advertisements') }}">
            @include('theme::partials.ad', ['region' => 'ad-beside-top'])
            @include('theme::partials.ad', ['region' => 'ad-beside'])
        </aside>
    @endif
</div>
@if (count($items) > 3)
    @include('theme::partials.ad', ['region' => 'ad-list'])
@endif
