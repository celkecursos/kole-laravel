{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsArticle): a news article with the right column --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
    $news = DemoSite::EXAM_NEWS[0];
@endphp
<x-layouts.exams :title="$x('n'.$news['n'])">
    <x-kole::site-section spacing="wide" :label="$x('news')">
        <div class="demo-site-list-side">
            <article class="demo-site-post-column">
                <x-kole::breadcrumb :items="[['label' => $x('exams'), 'route' => '/site/exams', 'icon' => 'house'], ['label' => $x('news'), 'route' => '/site/exams/news'], ['label' => $x('n'.$news['n'])]]" />
                <x-kole::section-header :level="1" size="section" :title="$x('n'.$news['n'])" :description="$x('s'.$news['n'])" />
                <div class="demo-line">
                    <x-kole::badge color="neutral" appearance="outline" format="pill" icon="calendar" :label="$news['date']" />
                    <x-kole::badge color="primary" appearance="soft" format="pill" :label="$x($news['region'])" />
                    <x-kole::badge color="neutral" appearance="soft" format="pill" :label="$news['city']" />
                </div>
                <x-kole::article-content class="demo-site-post-text">
                    <p>{{ $x('articleIntro') }}</p>
                    <h2>{{ $x('articleRoles') }}</h2>
                    <ul>
                        <li>{{ $x('articleRole1') }}</li>
                        <li>{{ $x('articleRole2') }}</li>
                        <li>{{ $x('articleRole3') }}</li>
                    </ul>
                    <h2>{{ $x('articleRegistration') }}</h2>
                    <p>{{ $x('articleRegistrationText') }}</p>
                    <h2>{{ $x('articleExamsTitle') }}</h2>
                    <p>{{ $x('articleExamsText') }}</p>
                </x-kole::article-content>
                <x-kole::alert severity="info" icon="sparkles" :message="$x('aiDisclaimer')" />
                <x-kole::card :title="$x('studyMaterial')">
                    <x-kole::list variant="no-border" :label="$x('studyMaterial')">
                        @foreach ([1, 4] as $n)
                            <x-kole::list-item icon="file-text" href="/site/exams/material">{{ $x('h'.$n) }}</x-kole::list-item>
                        @endforeach
                    </x-kole::list>
                </x-kole::card>
            </article>
            <x-site.exams-sidebar :recent="true" />
        </div>
    </x-kole::site-section>
</x-layouts.exams>
