{{--
    The front page's parts, under its first stories: the owner's own blocks, then six named places in the design's order.
    Each named place has a switch in the theme's settings. An empty place shows nothing, and one switched off keeps what
    is in it.
--}}
<x-teme::region name="front-sections" />
@foreach (['front-row-1' => 'show_front_row_1', 'front-wide' => 'show_front_wide', 'front-large' => 'show_front_large', 'front-read' => 'show_front_read', 'front-row-2' => 'show_front_row_2', 'front-row-3' => 'show_front_row_3'] as $place => $switch)
    @if ($themeSettings[$switch] ?? true)
        <x-teme::region :name="$place" />
    @endif
@endforeach
