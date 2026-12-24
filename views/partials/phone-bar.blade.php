{{-- The bar on small screens, where the side menu is hidden: Menu, the name, Search. Both open with no script. --}}
<header class="phone-bar">
    <details class="fold menu" name="phone-bar">
        <summary><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h11"/></svg><span class="sr-only">{{ __('Menu') }}</span></summary>
        <div class="fold-body">@include('theme::partials.sections')</div>
    </details>
    <p>@include('theme::partials.site-name')</p>
    <details class="fold search" name="phone-bar">
        <summary><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg><span class="sr-only">{{ __('Search') }}</span></summary>
        <div class="fold-body"><div class="find"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg><x-teme::search-overlay id="phone-search" /></div></div>
    </details>
</header>
