{{-- The orders a reader may choose for a list, from $page->sorts. Nothing unless the site allows more than one. --}}
@if (($page->sorts ?? null) !== null)
    <nav class="sorts" aria-label="{{ __('Order') }}">
        @foreach ($page->sorts['options'] as $sort)<a href="{{ $sort['url'] }}" rel="nofollow"@if ($sort['current']) aria-current="true"@endif>{{ $sort['label'] }}</a>@endforeach
    </nav>
@endif
