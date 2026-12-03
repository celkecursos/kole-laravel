{{-- Photo or initials: <x-kole::avatar :name="$user->name" :photo="$user->photo_url" size="2.5rem" />. `tone`: light · dark. `format`: circle · square. --}}
@props([
    'photo' => null,
    'name' => null,
    'initials' => null,
    'tone' => 'light',
    'format' => 'circle',
    'size' => null,
])
@php
    $photo = \Celke\Kole\Url::image($photo);
    if ($initials === null) {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $initials = $parts
            ? mb_strtoupper(mb_substr($parts[0], 0, 1).(count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''))
            : '';
    }
    $tone = in_array($tone, ['light', 'dark'], true) ? $tone : 'light';
    $format = in_array($format, ['circle', 'square'], true) ? $format : 'circle';
@endphp
<span {{ $attributes->class(['kl-avatar', "kl-avatar--{$format}", "kl-avatar--{$tone}"]) }} {!! \Celke\Kole\Css::attr(['--av-size' => $size]) !!} @if ($name) title="{{ $name }}" @endif>
    @if ($photo)
        <img src="{{ $photo }}" alt="" loading="lazy">
    @else
        <span class="kl-avatar-initials" aria-hidden="true">{{ $initials }}</span>
    @endif
</span>
