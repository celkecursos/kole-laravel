{{--
    Shows/hides content with animation. Any element with data-kl-toggle="id" opens and closes it
    (and gets aria-expanded). Closed, the content leaves the focus order (`inert`).

    <x-kole::button label="Filtros" data-kl-toggle="filtros" aria-controls="filtros" aria-expanded="false" />
    <x-kole::collapsible id="filtros">…</x-kole::collapsible>

    data-kl-toggle="a b" switches several at once. `open`: starts open. `orientation="horizontal"` animates the width.
--}}
@props(['id', 'open' => false, 'orientation' => 'vertical'])
<div id="{{ $id }}" {{ $attributes->class(['kl-collapsible', 'kl-collapsible--horizontal' => $orientation === 'horizontal', 'is-open' => $open]) }} @unless ($open) inert @endunless>
    <div class="kl-collapsible-inner">{{ $slot }}</div>
</div>
