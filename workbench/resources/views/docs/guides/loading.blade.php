{{-- kole-react demo/docs/pages/Loading.tsx --}}
@php
    $which = [
        ['savingForm', 'formSaving', 'saveSpinsRefusesRepeated'],
        ['buttonAction', 'buttonRowactionLoading', 'buttonStaysFocusableDoesnt'],
        ['openingPageCard', 'skeleton', 'skeletonHasContentsShape'],
        ['firstLoadList', 'tableCardlistLoading', 'skeletonsPlaceRowsReady'],
        ['pagingSortingFiltering', 'tableCardlistRefreshing', 'keepsCurrentDataDimmed'],
        ['areaNoKnownShape', 'loading', 'messageAnimationPlaceArea'],
        ['nothingScreenCanUsed', 'blockingLoading', 'coversScreenHoldsFocus'],
        ['youKnowHowMuch', 'progress', 'uploadImportPersonSees'],
        ['dashboardCardsCharts', 'statChartsLoading', 'eachCardLoadsOwn'],
        ['smallInlineBit', 'spinner', 'standaloneIndicatorLabelScreen'],
    ];
    $k = fn ($key) => 'docs.loadingGuide.texts.'.$key;
    $s = fn ($key) => t('docs.loadingGuide.sections.'.$key);
@endphp
<x-guide-page guide="loadingGuide" icon="loader-circle">
    <section class="doc-section" id="which-one">
        <h2 class="doc-section-title">{{ $s('whichOneUse') }}</h2>
        <x-kole::table :label="t($k('whichLoadingStateUse'))">
            <x-slot:header>
                <th scope="col">{{ t($k('situation')) }}</th>
                <th scope="col">{{ t($k('use')) }}</th>
                <th scope="col">{{ t($k('why')) }}</th>
            </x-slot:header>
            @foreach ($which as [$status, $use, $why])
                <tr>
                    <td class="is-featured">{{ t($k($status)) }}</td>
                    <td>{{ rich($k($use)) }}</td>
                    <td>{{ rich($k($why)) }}</td>
                </tr>
            @endforeach
        </x-kole::table>
        <p class="doc-p">{{ t($k('ruleThumbPreferMost')) }}</p>
    </section>

    <section class="doc-section" id="form">
        <h2 class="doc-section-title">{{ $s('save') }}</h2>
        <x-example id="loading-guide/Form" :title="$s('formSaving')">{{ rich($k('clickSaveSavingHolds')) }}</x-example>
        <x-example id="loading-guide/Button" :title="$s('buttonRowAction')">{{ rich($k('actionsOutsideFormLoading')) }}</x-example>
    </section>

    <section class="doc-section" id="page">
        <h2 class="doc-section-title">{{ $s('whenOpeningPage') }}</h2>
        <x-example id="loading-guide/Page" :title="$s('contentSkeleton')">{{ rich($k('skeletonShapeDataAria')) }}</x-example>
        <x-example id="loading-guide/Area" :title="$s('areaFullScreen')">{{ rich($k('loadingAreaWhenTheres')) }}</x-example>
    </section>

    <section class="doc-section" id="lists">
        <h2 class="doc-section-title">{{ $s('lists') }}</h2>
        <x-example id="loading-guide/List" :title="$s('firstLoadPagination')">{{ rich($k('loadingOnlyFirstTime')) }}</x-example>
    </section>

    <section class="doc-section" id="progress">
        <h2 class="doc-section-title">{{ $s('progressDashboards') }}</h2>
        <x-example id="loading-guide/Progress" :title="$s('progress')">{{ t($k('whenCanMeasuredUpload')) }}</x-example>
        <x-example id="loading-guide/Panel" :title="$s('indicatorsSpinner')" />
    </section>

    <section class="doc-section" id="more-examples">
        <h2 class="doc-section-title">{{ $s('moreExamples') }}</h2>
        <p class="doc-p">{{ t($k('moreExamplesDesc')) }}</p>
        <div class="demo-line">
            <x-kole::button href="/ui/progress" icon="chart-column" :label="t($k('seeProgress'))" appearance="outline" />
            <x-kole::button href="/ui/spinners" icon="loader-circle" :label="t($k('seeSpinners'))" appearance="outline" />
        </div>
    </section>

    <section class="doc-section" id="accessibility">
        <h2 class="doc-section-title">{{ $s('accessibility') }}</h2>
        <ul class="doc-list">
            <li>{{ rich($k('loadingSpinnerHaveRole')) }}</li>
            <li>{{ rich($k('skeletonDecorativeMarkArea')) }}</li>
            <li>{{ rich($k('buttonLoadingGetsAria')) }}</li>
            <li>{{ t($k('afterLoadingReportResult')) }}</li>
        </ul>
    </section>
</x-guide-page>
