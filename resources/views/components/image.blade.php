{{--
    Responsive image: <x-kole::image src="/img/foto.jpg" alt="Fachada" corners="rounded" ratio="16 / 9" width="20rem" />
    `corners`: square · rounded · circle. `thumbnail`: thin frame. `align`: left · center · right
    (left/right float with the text around). `ratio` crops without distortion. Lazy loading by default.
--}}
@props(['src', 'alt' => '', 'responsive' => true, 'corners' => 'square', 'thumbnail' => false, 'align' => null, 'ratio' => null, 'width' => null])
<img {{ $attributes->class([
    'kl-img',
    'kl-img--responsive' => $responsive,
    "kl-img--{$corners}" => in_array($corners, ['rounded', 'circle'], true),
    'kl-img--thumbnail' => $thumbnail,
    "kl-img--{$align}" => in_array($align, ['left', 'center', 'right'], true),
    'kl-img--crop' => (bool) $ratio,
])->merge(['loading' => 'lazy']) }} src="{{ \Celke\Kole\Url::image($src) ?? '' }}" alt="{{ $alt }}" {!! \Celke\Kole\Css::attr(['aspect-ratio' => $ratio, 'width' => $width]) !!}>
