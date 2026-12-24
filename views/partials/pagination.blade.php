{{-- A list's pages, given $pagination and optionally $label and the words $before and $next: Previous, the page numbers core works out, and Next. Nothing when there is one page. --}}
@if ($pagination->previous !== null || $pagination->next !== null)
    <nav class="pages" aria-label="{{ $label ?? __('Pages') }}">
        @if ($pagination->previous !== null)<a class="step" href="{{ $pagination->previous }}" rel="prev">{{ $before ?? __('Previous') }}</a>@endif
        @foreach ($pagination->pages() as $link)
            @if ($link['number'] === null)<span aria-hidden="true">…</span>@elseif ($link['current'])<span aria-current="page"><span class="sr-only">{{ __('Page') }} </span>{{ $link['number'] }}</span>@else<a href="{{ $link['url'] }}"><span class="sr-only">{{ __('Page') }} </span>{{ $link['number'] }}</a>@endif
        @endforeach
        @if ($pagination->next !== null)<a class="step" href="{{ $pagination->next }}" rel="next">{{ $next ?? __('Next') }}</a>@endif
    </nav>
@endif
