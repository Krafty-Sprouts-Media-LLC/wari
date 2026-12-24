{{-- The foot: the sections in one centred row, then the copyright and the menu in the Footer place. The follow icons show here on small screens only, where the side menu is hidden. --}}
@php($sections = array_filter($navigation['primary'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null))
@php($pages = array_filter($navigation['footer'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null))
<footer class="foot">
    @if ($sections !== [])
        <nav class="foot-sections" aria-label="{{ __('Sections, at the foot') }}">
            @foreach ($sections as $item)<a href="{{ $item['url'] }}"@if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a>@endforeach
        </nav>
    @endif
    <div class="foot-end">
        <p>© {{ $site->year }} {{ trim((string) ($themeSettings['copyright'] ?? '')) ?: $site->name }}</p>
        @if ($pages !== [])
            <nav aria-label="{{ __('Footer') }}">
                @foreach ($pages as $item)<a href="{{ $item['url'] }}"@if ($item['current']) aria-current="page"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a>@endforeach
            </nav>
        @endif
        @include('theme::partials.follow')
    </div>
</footer>
