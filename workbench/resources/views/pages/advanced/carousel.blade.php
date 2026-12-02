{{-- kole-react demo/pages/advanced/Carousels.tsx --}}
@php
    $c = fn (string $k) => t('pages.carousel.texts.'.$k);
    $images = [
        ['image' => scene('#1f5fe0', '#0b1a36'), 'alt' => tc('Paisagem azul ao anoitecer')],
        ['image' => scene('#f7931e', '#7a2e0e', '#fff3c4'), 'alt' => tc('Paisagem laranja ao entardecer')],
        ['image' => scene('#4fb3e8', '#15803d'), 'alt' => tc('Campo verde sob céu azul')],
    ];
    $light = [
        ['image' => scene('#dbeafe', '#93c5fd', '#fde68a'), 'alt' => $c('lightBlueLandscape')],
        ['image' => scene('#fef3c7', '#fcd34d', '#fb923c'), 'alt' => $c('yellowLandscape')],
        ['image' => scene('#dcfce7', '#86efac', '#fde68a'), 'alt' => $c('lightGreenLandscape')],
    ];
    $captions = [['Primeiro slide', 'Um conteúdo de exemplo para o primeiro slide.'], ['Segundo slide', 'Um conteúdo de exemplo para o segundo slide.'], ['Terceiro slide', 'Um conteúdo de exemplo para o terceiro slide.']];
    $withCaptions = fn (array $base) => array_map(fn ($s, $i) => $s + ['title' => tc($captions[$i][0]), 'description' => tc($captions[$i][1])], $base, array_keys($base));
    $ranged = array_map(fn ($s, $i) => $s + ['range' => [10000, 2000, null][$i]], $images, array_keys($images));
@endphp
<x-layouts.demo :title="t('pages.carousel.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.carousel.title')" icon="image" breadcrumb />

        <div class="demo-columns-3">
            <x-block :title="t('pages.carousel.sections.slidesOnly')" :description="$c('advancesOwnButtonCorner')">
                <x-kole::carousel :label="$c('slidesOnly')" :slides="$images" />
            </x-block>
            <x-block :title="t('pages.carousel.sections.controls')" :description="$c('previousNextArrows')">
                <x-kole::carousel :label="$c('controls')" :slides="$images" controls />
            </x-block>
            <x-block :title="t('pages.carousel.sections.indicators')" :description="$c('dashesTakeYouEach')">
                <x-kole::carousel :label="$c('indicators')" :slides="$images" controls indicators />
            </x-block>

            <x-block :title="t('pages.carousel.sections.captions')">
                <x-kole::carousel :label="$c('captions')" :slides="$withCaptions($images)" controls indicators />
            </x-block>
            <x-block :title="t('pages.carousel.sections.fade')" :description="$c('switchesFadeInsteadSliding')">
                <x-kole::carousel :label="$c('fade')" :slides="$images" controls transition="fade" />
            </x-block>
            <x-block :title="t('pages.carousel.sections.intervalPerSlide')" :description="$c('firstStays10S')">
                <x-kole::carousel :label="$c('intervalPerSlide')" :slides="$ranged" controls />
            </x-block>

            <x-block :title="t('pages.carousel.sections.noDragging')" :description="$c('turnsOffSwitchingDragging')">
                <x-kole::carousel :label="$c('noDragging')" :slides="$images" controls :drag="false" :autoplay="false" />
            </x-block>
            <x-block :title="t('pages.carousel.sections.darkVariant')" :description="$c('darkControlsCaptionsLight')">
                <x-kole::carousel :label="$c('darkVariant')" :slides="$withCaptions($light)" controls indicators dark />
            </x-block>
        </div>
    </div>
</x-layouts.demo>
