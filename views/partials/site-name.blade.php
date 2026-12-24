{{-- The site's logo or its name, as a link home. --n is about how wide the name is, in letters of ordinary width, which sizes it to fit one line. The logo is decoration when the name is beside it, so the name isn't read twice. --}}
@php
    $named = $site->logo === null || (bool) ($themeSettings['show_name_with_logo'] ?? false);
    $width = array_sum(array_map(fn (string $letter): float => match (true) {
        preg_match('/[\p{Han}\p{Hiragana}\p{Katakana}\p{Hangul}MW&@%]/u', $letter) === 1 => 1.95,
        preg_match('/[mw]/', $letter) === 1 => 1.6,
        preg_match('/[IJ]/', $letter) === 1 => 0.75,
        preg_match('/\p{Lu}/u', $letter) === 1 => 1.4,
        preg_match('/[iljftrs\s.,:\'’!|-]/u', $letter) === 1 => 0.62,
        default => 1.05,
    }, mb_str_split($site->name)));
@endphp
<a class="brand" href="{{ $site->url }}" style="--n:{{ max(6, round($width, 1)) }}">@if ($site->logo !== null)<x-teme::image :id="$site->logo->id" context="logo" :alt="$site->logo->alt" :decorative="$named" />@endif @if ($named)<span>{{ $site->name }}</span>@endif</a>
