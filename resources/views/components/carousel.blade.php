{{--
    Image carousel with captions, arrows, indicators and autoplay (kole-react's Carousel).

    <x-kole::carousel label="Destaques da loja" controls indicators :slides="[
        ['image' => '/img/inverno.jpg', 'alt' => 'Campo verde', 'title' => 'Campanha de inverno', 'description' => 'Até 20% em bebidas quentes.'],
        ['image' => '/img/frete.jpg', 'alt' => 'Morros', 'title' => 'Frete grátis'],
    ]" />

    `autoplay` (default: yes; off for people who prefer reduced motion), `range` (ms per slide;
    a slide's own `range` overrides it), `controls` (arrows), `indicators` (dashes), `transition`
    (slide · fade), `dark` (dark controls for light images), `drag` (swipe sideways), `ratio`.
--}}
@props([
    'slides' => [],
    'label' => '',
    'autoplay' => true,
    'range' => 5000,
    'controls' => false,
    'indicators' => false,
    'transition' => 'slide',
    'dark' => false,
    'drag' => true,
    'ratio' => '16 / 10',
])
@php
    $slides = array_values(array_map(fn ($s) => \Celke\Kole\Legacy::keys($s), (array) $slides));
    $n = count($slides);
@endphp
<section {{ $attributes->class(['kl-carousel', 'kl-carousel--'.$transition, 'kl-carousel--dark' => $dark, 'kl-carousel--no-drag' => ! $drag]) }}
         aria-roledescription="{{ __('kole::blade.carousel.role') }}" aria-label="{{ $label }}" data-kl-carousel
         data-autoplay="{{ $autoplay && $n > 1 ? 'true' : 'false' }}" data-range="{{ (int) $range }}" data-drag="{{ $drag ? 'true' : 'false' }}"
         data-pause="{{ __('kole::messages.carousel.pause') }}" data-resume="{{ __('kole::messages.carousel.resume') }}">
    <div class="kl-carousel-viewport" aria-live="{{ $autoplay && $n > 1 ? 'off' : 'polite' }}" {!! \Celke\Kole\Css::attr(['aspect-ratio' => $ratio]) !!}>
        <div class="kl-carousel-track">
            @foreach ($slides as $i => $s)
                <div @class(['kl-carousel-slide', 'is-current' => $i === 0]) role="group" aria-roledescription="slide"
                     aria-label="{{ __('kole::messages.carousel.position', ['n' => $i + 1, 'total' => $n]) }}"
                     @if (! empty($s['range'])) data-range="{{ (int) $s['range'] }}" @endif @if ($i !== 0) inert @endif>
                    <img src="{{ \Celke\Kole\Url::image($s['image'] ?? null) }}" alt="{{ $s['alt'] ?? '' }}" draggable="false">
                    @if (! empty($s['title']) || ! empty($s['description']))
                        <div class="kl-carousel-legend">
                            @if (! empty($s['title']))
                                <strong>{{ $s['title'] }}</strong>
                            @endif
                            @if (! empty($s['description']))
                                <span>{{ $s['description'] }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @if ($controls && $n > 1)
        <button type="button" class="kl-carousel-arrow kl-carousel-arrow--prev" aria-label="{{ __('kole::messages.carousel.previous') }}" data-kl-carousel-step="-1">{!! \Celke\Kole\Icons::svg('chevron-left') !!}</button>
        <button type="button" class="kl-carousel-arrow kl-carousel-arrow--next" aria-label="{{ __('kole::messages.carousel.next') }}" data-kl-carousel-step="1">{!! \Celke\Kole\Icons::svg('chevron-right') !!}</button>
    @endif
    @if ($indicators && $n > 1)
        <div class="kl-carousel-indicators">
            @foreach ($slides as $i => $s)
                <button type="button" @class(['kl-carousel-indicator', 'is-current' => $i === 0]) data-kl-carousel-go="{{ $i }}"
                        aria-label="{{ __('kole::messages.carousel.goTo', ['n' => $i + 1]) }}" @if ($i === 0) aria-current="true" @endif></button>
            @endforeach
        </div>
    @endif
    @if ($autoplay && $n > 1)
        <button type="button" class="kl-carousel-pause" aria-label="{{ __('kole::messages.carousel.pause') }}" data-kl-carousel-pause>
            <span data-kl-carousel-icon="pause">{!! \Celke\Kole\Icons::svg('pause') !!}</span>
            <span data-kl-carousel-icon="play" hidden>{!! \Celke\Kole\Icons::svg('play') !!}</span>
        </button>
    @endif
</section>
