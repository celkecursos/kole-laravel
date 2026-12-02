{{--
    Quote with author and source:
    <x-kole::quote author="Machado de Assis" source="Dom Casmurro" appearance="card">Texto citado.</x-kole::quote>
    `appearance`: simple (side stripe) · card (light background, icon). `align`: start · center · end.
--}}
@props(['author' => null, 'source' => null, 'color' => 'primary', 'appearance' => 'simple', 'align' => 'start', 'icon' => 'info'])
@php
    $color = in_array($color, ['primary', 'secondary', 'success', 'warning', 'danger', 'info', 'accent', 'dark'], true) ? $color : 'primary';
    $appearance = $appearance === 'card' ? 'card' : 'simple';
@endphp
<figure {{ $attributes->class(['kl-quote', "kl-quote--{$color}" => $color !== 'primary', "kl-quote--{$appearance}", "kl-quote--{$align}" => in_array($align, ['center', 'end'], true)]) }}>
    @if ($appearance === 'card'){!! \Celke\Kole\Icons::svg($icon, 'kl-quote-icon') !!}@endif
    <blockquote class="kl-quote-text">{{ $slot }}</blockquote>
    @if ($author || $source)
        <figcaption class="kl-quote-author">— {{ $author }}@if ($source) {{ $author ? __('kole::messages.quote.in').' ' : '' }}<cite>{{ $source }}</cite>@endif</figcaption>
    @endif
</figure>
