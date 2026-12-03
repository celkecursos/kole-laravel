{{--
    Buttons joined in a single block:
    <x-kole::button-group label="Exportar" severity="secondary" appearance="outline">
        <x-kole::button label="PDF" />
        <x-kole::button label="Excel" />
    </x-kole::button-group>

    `severity`, `appearance`, `format` and `size` are the defaults of the buttons inside (a button
    that sets its own severity or format keeps it). `orientation="vertical"`.
--}}
@props(['orientation' => 'horizontal', 'label' => null, 'severity' => null, 'appearance' => null, 'format' => null, 'size' => null])
@php
    $html = (string) $slot;
    if ($severity || $appearance || $format || $size) {
        $html = preg_replace_callback('/class="(kl-btn(?: [^"]*)?)"/', function ($m) use ($severity, $appearance, $format, $size) {
            $classes = explode(' ', $m[1]);
            $has = fn (string $re) => (bool) preg_grep($re, $classes);
            if ($severity && $severity !== 'primary' && ! $has('/^kl-btn--(secondary|success|warning|danger|info|accent|dark)$/')) {
                $classes[] = 'kl-btn--'.$severity;
            }
            // a toggle's pressed button stays solid
            if ($appearance && $appearance !== 'solid' && in_array('kl-btn--solid', $classes, true) && ! in_array('is-pressed', $classes, true)) {
                $classes = array_map(fn ($c) => $c === 'kl-btn--solid' ? 'kl-btn--'.$appearance : $c, $classes);
            }
            if ($format === 'rectangle' && ! in_array('kl-btn--rectangle', $classes, true)) {
                $classes[] = 'kl-btn--rectangle';
            }
            if (in_array($size, ['small', 'large'], true) && ! $has('/^kl-btn--(small|large)$/')) {
                $classes[] = 'kl-btn--'.$size;
            }

            return 'class="'.implode(' ', $classes).'"';
        }, $html);
    }
@endphp
<div role="group" @if ($label) aria-label="{{ $label }}" @endif {{ $attributes->class(['kl-btn-group', 'kl-btn-group--vertical' => $orientation === 'vertical']) }}>{!! $html !!}</div>
