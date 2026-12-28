{{-- Share this story, given $title and $url: three plain links, and a Copy link button that the script shows. --}}
@php
    $address = str_starts_with($url, 'http') ? $url : rtrim($site->url, '/').'/'.ltrim($url, '/');
    $to = [
        'facebook' => ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($address)],
        'x' => ['X', 'https://x.com/intent/post?url='.rawurlencode($address).'&text='.rawurlencode($title)],
        'pinterest' => ['Pinterest', 'https://www.pinterest.com/pin/create/button/?url='.rawurlencode($address).'&description='.rawurlencode($title)],
    ];
@endphp
<div class="share" role="group" aria-label="{{ __('Share this article') }}">
    <span aria-hidden="true">{{ __('Share this article') }}</span>
    @foreach ($to as $network => [$name, $link])
        <a href="{{ $link }}" target="_blank" rel="noopener nofollow">@include('theme::partials.mark', ['network' => $network])<span class="sr-only">{{ __('Share on :name', ['name' => $name]) }}</span></a>
    @endforeach
    <button type="button" data-copy="{{ $address }}" data-done="{{ __('Link copied') }}" hidden>{{ __('Copy link') }}</button>
    <span class="sr-only" role="status"></span>
</div>
