{{--
    Popover with title and content anchored to an element (kole-react's Popover).

    <x-kole::popover title="Frete grátis" content="Pedidos acima de R$ 300 em Curitiba.">
        <x-kole::button label="Sobre o frete" appearance="outline" />
    </x-kole::popover>

    The slot is the element that opens it. `content` (or slot `body` for HTML) and `title`.
    `position`: top · right · bottom · left (flips when it doesn't fit). `color`: primary ·
    secondary · success · warning · danger · info · accent · dark. `appearance`: default · header ·
    solid · soft. `trigger`: click · focus · hover. `width`: maximum width (default 17rem).
--}}
@props([
    'title' => null,
    'content' => null,
    'position' => 'top',
    'color' => 'primary',
    'appearance' => 'default',
    'trigger' => 'click',
    'width' => null,
])
@php
    $id = 'kl-pop-'.\Illuminate\Support\Str::random(6);
    $hover = $trigger === 'hover';
@endphp
<span {{ $attributes->class(['kl-popover-target']) }} data-kl-popover="{{ $id }}" data-trigger="{{ $trigger }}" data-position="{{ $position }}">
    {{ $slot }}
    <div id="{{ $id }}" role="{{ $hover ? 'tooltip' : 'dialog' }}" @if ($title) aria-label="{{ $title }}" @endif hidden data-kl-popover-panel
         @class(['kl-popover', 'kl-popover--'.$color => $color !== 'primary', 'kl-popover--'.$appearance => $appearance !== 'default'])
         {!! \Celke\Kole\Css::attr(['max-width' => $width]) !!}>
        <span class="kl-popover-arrow" aria-hidden="true"></span>
        @if ($title)
            <div class="kl-popover-title">{{ $title }}</div>
        @endif
        <div class="kl-popover-body">{{ $body ?? $content }}</div>
    </div>
</span>
