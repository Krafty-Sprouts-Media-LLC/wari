{{--
    A section's icon, given its $label. Teme's menu links have no icon of their own (see FINDINGS.md), so it is chosen
    from the words of the label; a section with no match gets a plain page. Decoration only: the label is always beside it.
--}}
@php
    $icons = [
        'all|latest|everything' => '<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/>',
        'food|drink|recipe|kitchen|cook' => '<path d="M5 3v6c0 4 6 4 6 0V3M8 3v18M19 21V3c-5 4-5 10 0 10"/>',
        'garden|plant|nature|outdoor' => '<path d="M20 4c-8-1-15 2-15 8a6 6 0 0 0 6 6c6 0 9-6 9-14ZM4 21 15 10"/>',
        'tool|machine|diy|repair' => '<path d="m14 7-9 9 3 3 9-9M13 4l7 7 1-4-4-4-4 1Z"/>',
        'beauty|style|fashion|clothing|hair' => '<path d="M8 4 3 8l3 3 2-1v10h8V10l2 1 3-3-5-4c-1 2-7 2-8 0Z"/>',
        'celebration|holiday|event|gift' => '<rect x="4" y="9" width="16" height="11" rx="1"/><path d="M3 9h18M12 9v11M12 9c-2-5-7-3-4 0m4 0c2-5 7-3 4 0"/>',
        'home|house|room|decor|interior' => '<path d="m3 11 9-8 9 8M5 10v11h14V10M10 21v-7h4v7"/>',
        'animal|pet|wildlife' => '<ellipse cx="7" cy="7" rx="2" ry="3"/><ellipse cx="17" cy="7" rx="2" ry="3"/><path d="M7 14c3-5 7-5 10 0s-2 7-5 5c-3 2-8 0-5-5Z"/>',
        'travel|place|world' => '<circle cx="12" cy="12" r="9"/><path d="m16 8-2 6-6 2 2-6 6-2Z"/>',
        'health|wellness|medical|fitness' => '<path d="M12 20s-8-5-8-11a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 6-8 11-8 11Z"/>',
        'tech|technology|gadget|computer' => '<rect x="3" y="4" width="18" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/>',
        'life|lifestyle|family|parenting|people' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1 1m12 12 1 1M5 19l1-1M18 6l1-1"/>',
    ];
    $drawing = '<path d="M6 3h9l4 4v14H6ZM9 11h7M9 15h7"/>';
    foreach ($icons as $words => $shape) {
        if (preg_match('/\b(?:'.$words.')s?\b/iu', $label) === 1) {
            $drawing = $shape;
            break;
        }
    }
@endphp
<svg class="ico" viewBox="0 0 24 24" aria-hidden="true">{!! $drawing !!}</svg>
