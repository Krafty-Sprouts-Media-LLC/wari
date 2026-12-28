{{--
    The people on a Team page. Teme's writers component gives $writers, those with the most stories first. Only people
    who have written a bio are shown: one with a role is part of the team and shown large, the others are the writers.
--}}
@php
    $shown = array_filter($writers, fn ($writer) => trim((string) ($writer->person->bio ?? '')) !== '');
    $team = array_filter($shown, fn ($writer) => trim((string) ($writer->role ?? '')) !== '');
    $others = array_filter($shown, fn ($writer) => trim((string) ($writer->role ?? '')) === '');
    $stories = fn (int $count, string $name): string => $count === 1 ? __('1 article by :name', ['name' => $name]) : __('All :count articles by :name', ['count' => number_format($count), 'name' => $name]);
@endphp
@if ($team !== [])
    <div class="team">
        @foreach ($team as $writer)
            <article class="member">
                @include('theme::partials.face', ['person' => $writer->person])
                <div>
                    <h2>@if ($writer->person->url !== '')<a href="{{ $writer->person->url }}">{{ $writer->person->name }}</a>@else{{ $writer->person->name }}@endif</h2>
                    <p class="role">{{ $writer->role }}</p>
                    @include('theme::partials.bio', ['bio' => $writer->person->bio, 'most' => 280])
                    @if ($writer->person->url !== '' && $writer->published > 0)<a class="more-from" href="{{ $writer->person->url }}">{{ $stories($writer->published, $writer->person->name) }}</a>@endif
                </div>
            </article>
        @endforeach
    </div>
@endif
@if ($others !== [])
    @if ($team !== [])<div class="block-head"><h2>{{ __('Writers') }}</h2></div>@endif
    <div class="people">
        @foreach ($others as $writer)
            <article class="person">
                @include('theme::partials.face', ['person' => $writer->person])
                <div>
                    <h{{ $team === [] ? 2 : 3 }}>@if ($writer->person->url !== '')<a href="{{ $writer->person->url }}">{{ $writer->person->name }}</a>@else{{ $writer->person->name }}@endif</h{{ $team === [] ? 2 : 3 }}>
                    @include('theme::partials.tally', ['total' => $writer->published])
                    @include('theme::partials.bio', ['bio' => $writer->person->bio, 'most' => 130])
                </div>
            </article>
        @endforeach
    </div>
@endif
