{{-- Template image area (striped, with a caption), to be replaced by the real photo. --}}
@props(['legend' => null, 'ratio' => null])
<div {{ $attributes->class(['demo-site-img']) }} {!! \Celke\Kole\Css::attr(['aspect-ratio' => $ratio]) !!} aria-hidden="true">{{ $legend }}</div>
