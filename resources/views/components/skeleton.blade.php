{{-- Loading silhouette: <x-kole::skeleton width="12rem" height="1.25rem" /> · format="circle". --}}
@props(['width' => '100%', 'height' => '1rem', 'format' => 'rectangle'])
<div {{ $attributes->class(['kl-skeleton', 'kl-skeleton--circle' => $format === 'circle']) }} {!! \Celke\Kole\Css::attr(['width' => $width, 'height' => $height]) !!} aria-hidden="true"></div>
