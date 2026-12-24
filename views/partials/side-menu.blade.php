{{-- The side menu, on screens from 961px: the name and tagline, the search, the sections and the follow icons. --}}
<aside class="side" aria-label="{{ __('Site') }}">
    <p class="side-name">@include('theme::partials.site-name')</p>
    @if ($site->tagline !== '')
        <p class="tagline">{{ $site->tagline }}</p>
    @endif
    <div class="find"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg><x-teme::search-overlay id="side-search" /></div>
    @include('theme::partials.sections')
    @if (($navigation['social'] ?? []) !== [])
        <div class="side-follow">
            <p class="caption">{{ __('Follow us') }}</p>
            @include('theme::partials.follow')
        </div>
    @endif
</aside>
