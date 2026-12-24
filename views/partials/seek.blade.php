{{-- A search field in the page, given its $id, its $value and its $label. A plain form, so it works with no script. --}}
<form class="seek" role="search" action="{{ $site->url }}" method="get">
    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
    <label class="sr-only" for="{{ $id }}">{{ $label }}</label>
    <input id="{{ $id }}" name="s" type="search" value="{{ $value }}" placeholder="{{ $label }}" enterkeyhint="search">
    <button type="submit">{{ __('Search') }}</button>
</form>
