{{-- Every page's frame: the side menu (a bar with a Menu button on small screens), then one column holding the header ad, the top line, the page's one <main> and the footer. A page with nothing to read, such as an error, says so with a "no-ads" section and has no ad. --}}
<x-teme::document>
    @include('theme::partials.side-menu')
    @include('theme::partials.phone-bar')
    <div class="page">
        @includeWhen(! $__env->hasSection('no-ads'), 'theme::partials.ad', ['region' => 'ad-top'])
        @include('theme::partials.top-line')
        <main id="main" tabindex="-1">
            @if ($isFront)
                <h1 class="sr-only">{{ $site->name }}</h1>
            @endif
            @yield('main')
        </main>
        @include('theme::partials.footer')
    </div>
</x-teme::document>
