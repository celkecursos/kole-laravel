{{--
    Image with a caption: <x-kole::figure src="/img/mapa.png" alt="Mapa" legend="Área atendida" width="14rem" />
    (or the caption in the slot). `legend-align`: start · center · end. `align`: left · center · right.
--}}
@props(['src', 'alt' => '', 'legend' => null, 'legendAlign' => 'start', 'corners' => 'rounded', 'thumbnail' => false, 'ratio' => null, 'align' => null, 'width' => null])
@php $caption = $slot->isNotEmpty() ? $slot : $legend; @endphp
<figure {{ $attributes->class(['kl-figure', "kl-figure--{$align}" => in_array($align, ['left', 'center', 'right'], true)]) }} {!! \Celke\Kole\Css::attr(['width' => $width]) !!}>
    <x-kole::image :src="$src" :alt="$alt" :corners="$corners" :thumbnail="$thumbnail" :ratio="$ratio" width="100%" />
    @if ($caption !== null && (string) $caption !== '')
        <figcaption @class(['kl-figure-legend', "kl-figure-legend--{$legendAlign}" => in_array($legendAlign, ['center', 'end'], true)])>{{ $caption }}</figcaption>
    @endif
</figure>
