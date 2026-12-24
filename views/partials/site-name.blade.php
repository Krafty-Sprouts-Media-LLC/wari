{{-- The site's logo or its name, as a link home. --n is the name's length, which sizes it to fit one line. The logo is decoration when the name is beside it, so the name isn't read twice. --}}
@php($named = $site->logo === null || (bool) ($themeSettings['show_name_with_logo'] ?? false))
<a class="brand" href="{{ $site->url }}" style="--n:{{ max(6, mb_strlen($site->name)) }}">@if ($site->logo !== null)<x-teme::image :id="$site->logo->id" context="logo" :alt="$site->logo->alt" :decorative="$named" />@endif @if ($named)<span>{{ $site->name }}</span>@endif</a>
