{{-- The start of a writer's $bio, in at most about $most characters: whole sentences where they fit, else up to a word. Web addresses are left out; the whole bio is on their page. --}}
@php
    $said = trim((string) preg_replace(['#\s*\bhttps?://\S+#iu', '/\s+/u'], ['', ' '], (string) $bio));
    if (mb_strlen($said) > $most) {
        $kept = '';
        foreach (preg_split('/(?<=[.!?])\s+/u', $said) ?: [] as $sentence) {
            if (mb_strlen($kept.' '.$sentence) > $most) {
                break;
            }
            $kept = trim($kept.' '.$sentence);
        }
        $said = mb_strlen($kept) > 40 ? $kept : rtrim((string) preg_replace('/\s+\S*$/u', '', mb_substr($said, 0, $most)), ' ,;:-').'…';
    }
@endphp
@if ($said !== '')<p class="bio">{{ $said }}</p>@endif
