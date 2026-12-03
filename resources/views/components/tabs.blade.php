{{--
    Tabs (kole-react's Tabs): the bar comes from `tabs`, each panel is an <x-kole::tab> in the slot.

    <x-kole::tabs id="customer" label="Dados do cliente" :tabs="[
        ['value' => 'general', 'label' => 'Geral', 'icon' => 'user'],
        ['value' => 'documents', 'label' => 'Documentos', 'icon' => 'paperclip', 'pendingCount' => 2],
        ['value' => 'history', 'label' => 'Histórico', 'disabled' => true],
    ]">
        <x-kole::tab value="general">…</x-kole::tab>
        <x-kole::tab value="documents">…</x-kole::tab>
    </x-kole::tabs>

    Each tab: value, label, icon, disabled, pendingCount, badge (HTML), href (a link: the server
    changes page) and group (neighboring tabs of the same group become one tab with a menu).
    `active`: the open tab (default: the first). `variant`: underline · classic · pills · soft ·
    outline · segmented · steps · card · blocks. `align`: start · center · end · fill · justified.
    `orientation`: horizontal · vertical · responsive. `iconOnTop`, `panel` (custom · box),
    `barPosition` (top · base). Page mode: `title` (+ `brand`, `back` URL, slot `actions`).
    Slot `header`: title on the left, on the same line as the tabs. Switching fires `kl-tab`
    (the value in event.detail) on the tabs.
--}}
@props([
    'tabs' => [],
    'active' => null,
    'label' => null,
    'variant' => 'underline',
    'align' => null,
    'orientation' => 'horizontal',
    'iconOnTop' => false,
    'panel' => 'custom',
    'barPosition' => 'top',
    'title' => null,
    'brand' => null,
    'back' => null,
    'id' => null,
])
@php
    $id ??= 'kl-tabs-'.\Illuminate\Support\Str::random(6);
    $list = array_values(array_map(fn ($t) => \Celke\Kole\Legacy::keys($t), $tabs instanceof \Illuminate\Support\Collection ? $tabs->all() : (array) $tabs));
    $active ??= $list[0]['value'] ?? null;
    $vertical = $orientation === 'vertical';
    $alignment = $align ?? ($variant === 'underline' ? 'fill' : 'start');
    // neighboring tabs of the same group become one entry (a tab with a menu)
    $entries = [];
    foreach ($list as $i => $tab) {
        $g = $tab['group'] ?? null;
        $last = $entries ? $entries[count($entries) - 1] : null;
        if ($g && $last && ($last['group'] ?? null) === $g) {
            $entries[count($entries) - 1]['tabs'][] = $tab;
        } elseif ($g) {
            $entries[] = ['group' => $g, 'tabs' => [$tab]];
        } else {
            $entries[] = ['tab' => $tab, 'i' => $i];
        }
    }
    $page = (bool) $title;
@endphp
<div {{ $attributes->class([
    'kl-tabs', 'kl-tabs--'.$variant, 'kl-tabs--align-'.$alignment, 'kl-tabs--'.$orientation => $orientation !== 'horizontal',
    'kl-tabs--icon-above' => $iconOnTop, 'kl-tabs--panel-box' => $panel === 'box', 'kl-tabs--bar-base' => $barPosition === 'base', 'kl-tabs--page' => $page,
]) }} id="{{ $id }}" data-kl-tabs>
    @if ($page)
        <div class="kl-tabs-band">
            <header class="kl-header">
                <div class="kl-header-top">
                    @if ($back)
                        <a class="kl-back" href="{{ \Celke\Kole\Url::link($back) }}" aria-label="{{ __('kole::messages.common.back') }}" title="{{ __('kole::messages.common.back') }}">{!! \Celke\Kole\Icons::svg('arrow-left') !!}</a>
                    @endif
                    <div class="kl-header-titles">
                        <div class="kl-tabs-titles">
                            <h1 class="kl-header-title">{{ $title }}</h1>
                            @if ($brand)
                                <span class="kl-tabs-ident">{{ $brand }}</span>
                            @endif
                        </div>
                    </div>
                    @isset($actions)
                        <div class="kl-header-actions">{{ $actions }}</div>
                    @endisset
                </div>
            </header>
            @include('kole::partials.tabs-bar')
        </div>
    @elseif (isset($header))
        <div class="kl-tabs-top">
            <div class="kl-tabs-header">{{ $header }}</div>
            @include('kole::partials.tabs-bar')
        </div>
    @else
        @include('kole::partials.tabs-bar')
    @endif
    @if ($slot->isNotEmpty())
        <div class="kl-tabs-panels">{{ $slot }}</div>
    @endif
</div>
