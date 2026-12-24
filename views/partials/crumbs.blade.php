{{-- The trail to a page, given $crumbs, core's own list or null. An article leaves its own title off the end with $whole false; a page with a short name keeps it. --}}
@php($trail = ($whole ?? true) ? ($crumbs ?? []) : array_slice($crumbs ?? [], 0, -1))
@if (count($crumbs ?? []) > 1)
    <nav class="crumbs" aria-label="{{ __('Breadcrumb') }}">
        <ol>@foreach ($trail as $crumb)<li>@if (($whole ?? true) && $loop->last)<span aria-current="page">{{ $crumb->name }}</span>@else<a href="{{ $crumb->url }}">{{ $crumb->name }}</a>@endif</li>@endforeach</ol>
    </nav>
@endif
