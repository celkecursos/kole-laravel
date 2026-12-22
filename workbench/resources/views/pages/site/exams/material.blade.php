{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsMaterial): a study material, with the call to the partner store --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
@endphp
<x-layouts.exams :title="$x('materialTitle')">
    <x-kole::site-section spacing="wide" width="narrow" :label="$x('studyMaterial')">
        <div class="demo-stack">
            <x-kole::breadcrumb :items="[['label' => $x('exams'), 'route' => '/site/exams', 'icon' => 'house'], ['label' => $x('studyMaterial')]]" />
            <x-kole::section-header :level="1" size="page" :title="$x('materialTitle')" />
            <div class="demo-line">
                @foreach (DemoSite::EXAM_MODULES as $key)
                    <x-kole::badge color="primary" appearance="soft" format="pill" :label="$x($key)" />
                @endforeach
            </div>
            <x-kole::article-content class="demo-site-post-text"><p>{{ $x('materialText') }}</p></x-kole::article-content>
            <div class="demo-exam-offer">
                <x-kole::button :label="$x('checkOffer')" icon="shopping-cart" size="large" severity="success" href="/site/exams/material" />
                <small>{{ $x('checkOfferText') }}</small>
            </div>
            <x-kole::card :title="$x('relatedExams')">
                <x-kole::list variant="no-border" :label="$x('relatedExams')">
                    @foreach (array_slice(DemoSite::EXAM_POSITIONS, 1, 2) as $p)
                        <x-kole::list-item icon="landmark" :title="$p['exam']">{{ $x('role'.$p['role']) }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
            <p class="demo-exam-note">{{ $x('materialDisclaimer') }}</p>
        </div>
    </x-kole::site-section>
</x-layouts.exams>
