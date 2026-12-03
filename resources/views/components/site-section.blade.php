{{-- A website section (kole-react's SiteSection): `background` default · surface · navy…, `spacing` compact · medium · large, `width` default · narrow, `label`. --}}
@props(['background' => 'default', 'width' => 'default', 'spacing' => 'medium', 'label' => null])
<section {{ $attributes->class(['kl-site-section', 'kl-site-section--'.$background, 'kl-site-section--'.$spacing, 'kl-site-section--narrow' => $width === 'narrow']) }} @if ($label) aria-label="{{ $label }}" @endif>
    <div class="kl-site-section-in">{{ $slot }}</div>
</section>
