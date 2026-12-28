{{-- The site's three newest stories, for a list too short to fill a page. Teme's items component gives $items; its `not` attribute holds the addresses already on the page. --}}
@php
    $already = $attributes->get('not') ?? [];
    $fresh = array_slice(array_values(array_filter($items, fn ($item) => ! in_array($item->url, $already, true))), 0, 3);
@endphp
@if (count($fresh) === 3)
    <section class="block" aria-labelledby="newest-h">
        <div class="block-head"><h2 id="newest-h">{{ __('New on :site', ['site' => $site->name]) }}</h2></div>
        <div class="grid across-3">
            @foreach ($fresh as $item)
                @include('theme::partials.card', ['item' => $item, 'level' => 3])
            @endforeach
        </div>
    </section>
@endif
