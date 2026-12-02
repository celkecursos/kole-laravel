{{--
    Modal dialog. Opens with any [data-kl-open="id"] element (or
    Kole.openDialog('id')); closes on ×, Esc, the mask and [data-kl-close].
    Traps the focus and gives it back to whoever opened it.

    <x-kole::button label="Novo" data-kl-open="novo-usuario" />
    <x-kole::dialog id="novo-usuario" title="Novo usuário" icon="user-plus" :open="$errors->any()">
        <form id="form-novo" method="POST" action="{{ route('users.store') }}">@csrf …</form>
        <x-slot:footer>
            <x-kole::button label="Cancelar" severity="secondary" data-kl-close />
            <x-kole::button type="submit" form="form-novo" label="Salvar" icon="save" />
        </x-slot:footer>
    </x-kole::dialog>

    `open`: already opens on load (e.g. came back from the server with a validation error).
    `size`: small · medium · large · xlarge · full. `scroll`: body (fixed header/footer) · page (the
    dialog grows and the overlay scrolls). `fullScreenBelow`: sm · md · lg · xl · xxl. `animation`:
    scale · slide-right · slide-up · newspaper · fall · rotate-horizontal · rotate-vertical ·
    super-scale · licensePlate · flip-up · rotate-left.
--}}
@props([
    'id',
    'title' => '',
    'subtitle' => null,
    'icon' => null,
    'size' => 'medium',
    'appearance' => 'central',
    'position' => 'center',
    'dismissible' => true,
    'open' => false,
    // dark header (light = default)
    'tone' => 'light',
    'scroll' => 'body',
    'fullScreenBelow' => null,
    'animation' => 'default',
])
@php
    $titleId = $id.'-titulo';
    $side = $appearance === 'side';
    $size = in_array($size, ['small', 'medium', 'large', 'xlarge', 'full'], true) ? $size : 'medium';
    $fullScreenBelow = in_array($fullScreenBelow, ['sm', 'md', 'lg', 'xl', 'xxl'], true) ? $fullScreenBelow : null;
    $animation = in_array($animation, ['scale', 'slide-right', 'slide-up', 'newspaper', 'fall', 'rotate-horizontal', 'rotate-vertical', 'super-scale', 'licensePlate', 'flip-up', 'rotate-left'], true) ? $animation : null;
    $pageScroll = ! $side && $scroll === 'page';
@endphp
<div id="{{ $id }}" @class(['kl-overlay', 'kl-overlay--side' => $side, 'kl-overlay--top' => ! $side && $position === 'top', 'kl-overlay--scroll' => $pageScroll, 'kl-overlay--full-'.$fullScreenBelow => $fullScreenBelow])
     data-kl-dismissible="{{ $dismissible ? 'true' : 'false' }}" @if ($open) data-kl-opened @endif hidden>
    <div {{ $attributes->class(['kl-dialog', 'kl-dialog--'.($side && $size === 'full' ? 'large' : $size), 'kl-dialog--side' => $side, 'kl-dialog--scroll-page' => $pageScroll,
        'kl-dialog--anim-'.$animation => ! $side && $animation, 'kl-dialog--full-'.$fullScreenBelow => $fullScreenBelow, 'kl-dialog--dark' => $tone === 'dark']) }}
         role="dialog" aria-modal="true" aria-labelledby="{{ $titleId }}" tabindex="-1">
        <div class="kl-dialog-head">
            @if ($icon)
                <span class="kl-dialog-icon">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
            @endif
            <div class="kl-dialog-titles">
                <span class="kl-dialog-title" id="{{ $titleId }}">{{ $title }}</span>
                @if ($subtitle)
                    <span class="kl-dialog-sub">{{ $subtitle }}</span>
                @endif
            </div>
            <button type="button" class="kl-dialog-close" aria-label="{{ __('kole::messages.common.close') }}" title="{{ __('kole::messages.common.close') }}" data-kl-close>{!! \Celke\Kole\Icons::svg('x') !!}</button>
        </div>
        <div class="kl-dialog-body">{{ $slot }}</div>
        @isset($footer)
            <div class="kl-dialog-footer">{{ $footer }}</div>
        @endisset
    </div>
</div>
