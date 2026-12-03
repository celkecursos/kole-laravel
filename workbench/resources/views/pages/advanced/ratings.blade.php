{{-- kole-react demo/pages/advanced/Ratings.tsx --}}
@php
    $r = fn (string $k, array $v = []) => t('pages.ratings.texts.'.$k, $v);
    $messages = [$r('veryBad'), $r('bad'), $r('fair'), $r('good'), $r('excellent')];
@endphp
<x-layouts.demo :title="t('pages.ratings.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.ratings.title')" icon="star" breadcrumb />

        <div class="demo-columns">
            <x-block :title="t('pages.ratings.sections.basic')">
                <div class="demo-rating">
                    <p>{{ $r('showSome') }}<x-kole::icon name="heart" class="demo-rating-heart" />{{ $r('rating') }}</p>
                    <x-kole::rating :label="$r('basicRating')" :value="4" />
                </div>
            </x-block>
            <x-block :title="t('pages.ratings.sections.halfStars')" :description="$r('step05Left')">
                <div class="demo-rating" data-wb-rating-out>
                    <p>{{ $r('dontForgetRateProduct') }}</p>
                    <x-kole::rating :label="$r('productRating')" :value="2.5" step="0.5" />
                    <code class="demo-util-result">valor: <span data-wb-out>2.5</span></code>
                </div>
            </x-block>

            <x-block :title="t('pages.ratings.sections.messagesRating')">
                <div class="demo-rating">
                    <p>{{ $r('yourRatingMattersLot') }}</p>
                    <x-kole::rating :label="$r('ratingMessage')" :value="4" :messages="$messages" />
                </div>
            </x-block>
            <x-block :title="t('pages.ratings.sections.savingServer')" :description="$r('onchangeReturnsPromiseComponent')">
                <div class="demo-rating" data-wb-rating-save="{{ $r('ratingRecorded') }}" data-wb-detail="{{ $r('n5', ['v' => '{v}']) }}">
                    <p>{{ $r('thanksRating') }}</p>
                    <x-kole::rating :label="$r('ratingSavedServer')" :value="2" :busy-text="$r('sendingYourRating')" />
                </div>
            </x-block>

            <x-block :title="t('pages.ratings.sections.hover')" :description="$r('onhoverReportsRatingUnder')">
                <div class="demo-rating" data-wb-rating-hover>
                    <p>{{ $r('giveYourRating') }}<strong class="demo-rating-num" data-wb-out>3</strong></p>
                    <x-kole::rating :label="$r('ratingHoverEvent')" :value="3" icon="heart" />
                </div>
            </x-block>
            <x-block :title="t('pages.ratings.sections.clear')" :description="$r('clearableShowsButtonReset')">
                <div class="demo-rating">
                    <p>{{ $r('thankYouSoMuch') }}</p>
                    <x-kole::rating :label="$r('ratingCanCleared')" :value="3" clearable />
                </div>
            </x-block>
        </div>

        <x-block :title="t('pages.ratings.sections.readOnlyManyStars')" :description="$r('acceptsFractionsEG')">
            <div class="demo-rating demo-rating--read">
                <x-kole::rating :label="$r('supplierRating')" :value="7.5" :max="10" read-only />
                <x-kole::rating :label="$r('averageRating')" :value="3.7" read-only size="large" />
                <x-kole::rating :label="$r('deliveryRating')" :value="4.2" read-only size="small" />
            </div>
        </x-block>
    </div>
</x-layouts.demo>
