{{--
    A dot or a count over the corner of an avatar, button or icon:
    <x-kole::with-badge :content="5" description="5 mensagens não lidas"><x-kole::avatar name="Diego Alves" /></x-kole::with-badge>
    <x-kole::with-badge dot color="success" position="bottom-right" description="Online">…</x-kole::with-badge>
    `max` (99): above it shows "99+". `position`: top-right · top-left · bottom-right · bottom-left.
    `description`: what the badge means, for screen readers.
--}}
@props(['content' => null, 'max' => 99, 'dot' => false, 'color' => 'danger', 'position' => 'top-right', 'description' => null])
@php
    $empty = $content === null || $content === false || $content === '';
    $text = is_numeric($content) && $content > $max ? $max.'+' : $content;
    $position = in_array($position, ['top-right', 'top-left', 'bottom-right', 'bottom-left'], true) ? $position : 'top-right';
@endphp
<span {{ $attributes->class(['kl-with-badge']) }}>
    {{ $slot }}
    @if ($dot || ! $empty)
        <span @class(['kl-with-badge-brand', "is-{$position}", $dot ? 'kl-with-badge-dot' : 'kl-badge kl-badge--solid kl-badge--pill kl-badge--small']) data-color="{{ $color }}">@unless ($dot){{ $text }}@endunless @if ($description)<span class="kl-sr">{{ $description }}</span>@endif</span>
    @endif
</span>
