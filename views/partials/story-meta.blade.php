{{-- The small line over a story's title, given $kicker, $minutes and optionally $level: its section, then how long it takes to read, unless the theme's settings hide that. --}}
@php($minutes = ($themeSettings['show_reading_time'] ?? true) ? ($minutes ?? 0) : 0)
@if ($kicker !== null || ($minutes ?? 0) > 0)
    <p class="meta">@if ($kicker !== null)<a class="kicker" href="{{ $kicker->url }}">{{ $kicker->name }}</a>@endif @if (($minutes ?? 0) > 0)<span>{{ __(':count min read', ['count' => $minutes]) }}</span>@endif</p>
@endif
