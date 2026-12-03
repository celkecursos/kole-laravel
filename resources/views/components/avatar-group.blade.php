{{--
    Overlapping avatars with "+N" at the end (assignees, members, participants):
    <x-kole::avatar-group :people="[['name' => 'Ana Souza'], ['name' => 'Bruno Lima', 'photo' => $url]]" :max="4" />
    `max` (3) · `size` (1.75rem) · `label`: start of the accessible name (default "Responsáveis").
--}}
@props(['people' => [], 'max' => 3, 'size' => '1.75rem', 'label' => __('kole::messages.avatarGroup.label')])
@php
    $people = array_values(array_filter(\Celke\Kole\Legacy::keys((array) $people), fn ($p) => ! empty($p['name'])));
    $visible = array_slice($people, 0, max(1, (int) $max));
    $rest = count($people) - count($visible);
    $names = array_column($people, 'name');
    $list = count($names) > 1 ? implode(', ', array_slice($names, 0, -1)).' '.__('kole::blade.join.and').' '.end($names) : ($names[0] ?? '');
@endphp
@if ($people)
    <span {{ $attributes->class(['kl-avatar-group']) }} {!! \Celke\Kole\Css::attr(['--av-size' => $size]) !!} role="img" aria-label="{{ $label }}: {{ $list }}" title="{{ $list }}">
        @foreach ($visible as $p)
            <x-kole::avatar :name="$p['name']" :photo="$p['photo'] ?? null" :size="$size" />
        @endforeach
        @if ($rest > 0)
            <span class="kl-avatar kl-avatar--circle kl-avatar--light kl-avatar-group-more" aria-hidden="true"><span class="kl-avatar-initials">+{{ $rest }}</span></span>
        @endif
    </span>
@endif
