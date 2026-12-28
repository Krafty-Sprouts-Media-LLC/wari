{{-- A $person's picture, or their initials when they have none. Decoration: their name is beside it. --}}
@if ($person->picture !== null)
    <img class="face" src="{{ $person->picture['url'] }}" alt="" width="112" height="112" loading="lazy">
@else
    @include('theme::partials.initials', ['name' => $person->name])
@endif
