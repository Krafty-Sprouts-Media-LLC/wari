{{-- The small line over a story's title, given $kicker, $minutes and, on the article itself, $article: its section, then how long it takes to read when the theme's settings ask for it. Lists and articles have a setting each. In a section's lists $named holds its topics' addresses, and only those are named. --}}
@php($kicker = $kicker !== null && ($named ?? null) !== null && ! in_array($kicker->url, $named, true) ? null : $kicker)
@php($minutes = ($themeSettings[($article ?? false) ? 'show_reading_time' : 'show_list_reading_time'] ?? false) ? ($minutes ?? 0) : 0)
@if ($kicker !== null || ($minutes ?? 0) > 0)
    <p class="meta">@if ($kicker !== null)<a class="kicker" href="{{ $kicker->url }}">{{ $kicker->name }}</a>@endif @if (($minutes ?? 0) > 0)<span>{{ __(':count min read', ['count' => $minutes]) }}</span>@endif</p>
@endif
