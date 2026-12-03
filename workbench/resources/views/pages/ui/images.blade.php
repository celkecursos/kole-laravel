{{-- kole-react demo/pages/ui/Images.tsx --}}
@php
    $img = fn ($n) => '/workbench-assets/img/'.$n.'.svg';
    $text = t('pages.images.texts.sampleTextFlowingAround');
@endphp
<x-layouts.demo :title="t('pages.images.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.images.title')" icon="image" breadcrumb />
        <div class="demo-columns-3">
            <x-block :title="t('pages.images.sections.responsiveImage')" :description="t('pages.images.texts.shrinksFitContainerNever')">
                <div><x-kole::image :src="$img('mar')" :alt="t('pages.images.texts.blueLandscapeSunHills')" ratio="1 / 1" width="12.5rem" /></div>
            </x-block>
            <x-block :title="t('pages.images.sections.roundedCorners')" :description="rich('pages.images.texts.roundedCornersDesc')">
                <div><x-kole::image :src="$img('afternoon')" :alt="t('pages.images.texts.landscapeSunset')" corners="rounded" ratio="1 / 1" width="12.5rem" /></div>
            </x-block>
            <x-block :title="t('pages.images.sections.roundImage')" :description="rich('pages.images.texts.roundImageDesc')">
                <div><x-kole::image :src="$img('field')" :alt="t('pages.images.texts.countrysideLandscape')" corners="circle" ratio="1 / 1" width="12.5rem" /></div>
            </x-block>
        </div>
        <div class="demo-columns-3">
            <x-block :title="t('pages.images.sections.leftAligned')">
                <div class="demo-img-flow">
                    <x-kole::image :src="$img('pink')" :alt="t('pages.images.texts.pinkLandscape')" corners="rounded" align="left" ratio="1 / 1" width="8rem" />
                    <p>{{ $text }}</p>
                </div>
            </x-block>
            <x-block :title="t('pages.images.sections.centered')">
                <div><x-kole::image :src="$img('forest')" :alt="t('pages.images.texts.greenLandscape')" corners="rounded" align="center" ratio="1 / 1" width="12.5rem" /></div>
            </x-block>
            <x-block :title="t('pages.images.sections.rightAligned')">
                <div class="demo-img-flow">
                    <x-kole::image :src="$img('desert')" :alt="t('pages.images.texts.desertLandscape')" corners="rounded" align="right" ratio="1 / 1" width="8rem" />
                    <p>{{ $text }}</p>
                </div>
            </x-block>
        </div>
        <div class="demo-columns-4">
            <div class="demo-span-2">
                <x-block :title="t('pages.images.sections.figures')" :description="t('pages.images.texts.imageCaptionCaptionCan')">
                    <div class="demo-img-flow">
                        <x-kole::figure :src="$img('night')" :alt="t('pages.images.texts.nightLandscape')" :legend="t('pages.images.texts.captionImageAbove')" ratio="4 / 3" width="12rem" />
                        <x-kole::figure :src="$img('mar')" :alt="t('pages.images.texts.blueLandscape')" :legend="t('pages.images.texts.captionImageAbove')" legend-align="end" align="right" ratio="4 / 3" width="12rem" />
                    </div>
                </x-block>
            </div>
            <x-block :title="t('pages.images.sections.thumbnail')" :description="t('pages.images.texts.thinBorderPaddingAround')">
                <div><x-kole::image :src="$img('field')" :alt="t('pages.images.texts.countrysideLandscape')" thumbnail ratio="1 / 1" width="10rem" /></div>
            </x-block>
            <x-block :title="t('pages.images.sections.roundThumbnail')">
                <div><x-kole::image :src="$img('afternoon')" :alt="t('pages.images.texts.landscapeSunset')" thumbnail corners="circle" ratio="1 / 1" width="10rem" /></div>
            </x-block>
        </div>
        <x-block :title="t('pages.images.sections.aspectRatioCrop')" :description="t('pages.images.texts.sameImageCroppedWithout')">
            <div class="demo-line">
                @foreach (['1 / 1', '4 / 3', '16 / 9', '3 / 4'] as $p)
                    <x-kole::figure :src="$img('desert')" :alt="t('pages.images.texts.crop', ['p' => $p])" :legend="$p" legend-align="center" :ratio="$p" width="11rem" />
                @endforeach
            </div>
        </x-block>
        <div class="demo-columns">
        <x-block :title="t('pages.images.sections.avatars')" :description="t('pages.images.texts.nameInitialsWhenTheres')">
            <div class="demo-line demo-line--center">
                <x-kole::avatar name="Ana Pereira" />
                <x-kole::avatar name="Bruno Lima" tone="dark" />
                <x-kole::avatar name="Carla Dias" format="square" size="2.5rem" />
                <x-kole::avatar name="Daniel Moreira" :photo="$img('portrait-dm')" size="3rem" />
            </div>
        </x-block>
        @php
            $photos = [
                ['name' => 'frente.svg', 'size' => 18000, 'url' => $img('portrait-ap-1')],
                ['name' => 'perfil.svg', 'size' => 17500, 'url' => $img('portrait-ap-2')],
                ['name' => 'lateral.svg', 'size' => 17900, 'url' => $img('portrait-ap-3')],
            ];
        @endphp
        <x-block :title="t('pages.images.sections.photo')" :description="t('pages.images.texts.sizesSmMdLg')">
            <div class="demo-line">
                <x-kole::photo name="Ana Pereira" :photos="$photos[0]['url']" size="sm" />
                <x-kole::photo name="Ana Pereira" :photos="$photos" zoomable>
                    <x-slot:overlay>
                        <span class="wb-photo-badge"><x-kole::status :label="t('pages.images.texts.n3Photos')" severity="info" /></span>
                    </x-slot:overlay>
                </x-kole::photo>
                <x-kole::photo name="Ana Pereira" :photos="$photos[2]" size="lg" zoomable />
                <x-kole::photo name="Bruno Lima" />
                <x-kole::photo name="Carla Dias">
                    <x-slot:no-photo>
                        <span class="wb-photo-missing">{{ t('pages.images.texts.photoUnavailable') }}</span>
                    </x-slot:no-photo>
                </x-kole::photo>
            </div>
        </x-block>
        </div>
    </div>
</x-layouts.demo>
