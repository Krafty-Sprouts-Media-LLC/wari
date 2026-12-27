{{-- The side menu, on screens from 961px: the name and tagline, the search, the sections and the follow icons. The search is a plain field: the column is too narrow for a list of suggestions. --}}
<aside class="side" aria-label="{{ __('Site') }}">
    <p class="side-name">@include('theme::partials.site-name')</p>
    @if ($site->tagline !== '')
        <p class="tagline">{{ $site->tagline }}</p>
    @endif
    <div class="find"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
        <form role="search" action="{{ $site->url }}" method="get">
            <label for="side-search">{{ __('Search') }}</label>
            <input id="side-search" name="s" type="search" placeholder="{{ __('Search') }}" autocomplete="off" enterkeyhint="search">
            <button type="submit">{{ __('Search') }}</button>
        </form>
    </div>
    @include('theme::partials.sections')
    @if (($navigation['social'] ?? []) !== [])
        <div class="side-follow">
            <p class="caption">{{ __('Follow us') }}</p>
            @include('theme::partials.follow')
        </div>
    @endif
</aside>
