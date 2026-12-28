{{-- How many stories a list holds, given $total. Nothing when Teme doesn't know, or there are none. --}}
@if (($total ?? 0) > 0)
    <p class="tally">{{ $total === 1 ? __('1 article') : __(':count articles', ['count' => number_format($total)]) }}</p>
@endif
