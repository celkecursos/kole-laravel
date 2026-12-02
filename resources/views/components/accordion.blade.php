{{--
    List of sections that open and close (kole-react's Accordion).

    <x-kole::accordion :default-open-items="['deadline']">
        <x-kole::accordion-item value="deadline" title="Qual o prazo de entrega?" icon="truck">…</x-kole::accordion-item>
        <x-kole::accordion-item value="returns" title="Como faço uma troca?">…</x-kole::accordion-item>
    </x-kole::accordion>

    `multiple`: several open at the same time. `variant`: default · no-border · solid · soft · outline.
    `color`: primary · secondary · success · warning · danger · info · accent · dark. `separated`: space
    between the items. `icon`: arrow · more (+/−) · none. `iconPosition`: end · start.
--}}
@props([
    'defaultOpenItems' => [],
    'open' => null,
    'multiple' => false,
    'variant' => 'default',
    'color' => null,
    'separated' => false,
    'icon' => 'arrow',
    'iconPosition' => 'end',
])
@php
    $variant = in_array($variant, ['default', 'no-border', 'solid', 'soft', 'outline'], true) ? $variant : 'default';
    $icon = in_array($icon, ['arrow', 'more', 'none'], true) ? $icon : 'arrow';
@endphp
<div {{ $attributes->class([
    'kl-accordion',
    'kl-accordion--'.$variant,
    'kl-accordion--'.$color => $color && $color !== 'primary',
    'kl-accordion--separated' => $separated,
    'kl-accordion--icon-start' => $iconPosition === 'start',
]) }} data-kl-accordion @if ($multiple) data-multiple @endif data-kl-indicator="{{ $icon }}">
    {{ $slot }}
</div>
