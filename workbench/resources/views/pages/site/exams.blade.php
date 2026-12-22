{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsHome): the public exams website's home --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
    $number = fn (int $n) => number_format($n, 0, ',', '.');
    [$featured, $others] = [DemoSite::EXAM_NEWS[0], array_slice(DemoSite::EXAM_NEWS, 1, 4)];
@endphp
<x-layouts.exams :title="$x('exams')">
    <x-kole::hero-section :eyebrow-badge="$x('updatedToday', ['date' => '08/12/2026'])" :title="$x('heroTitle')" :highlight="$x('heroHighlight')" :description="$x('heroText')">
        <x-kole::search-input appearance="accent" action="/site/exams/news" :placeholder="$x('searchExams')" :button-label="$x('search')" />
        <x-slot:aside>
            <div class="demo-exam-states">
                <div class="demo-exam-states-head">
                    <h2>{{ $x('byState') }}</h2>
                    <span>{{ $x('statesCount') }}</span>
                </div>
                <nav aria-label="{{ $x('byState') }}">
                    <ul>
                        @foreach (DemoSite::EXAM_STATES as $uf)
                            <li><a href="/site/exams/news?uf={{ $uf }}">{{ $uf }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            </div>
        </x-slot:aside>
    </x-kole::hero-section>

    <x-kole::site-section :label="$x('stayInformed')">
        <x-kole::section-header :eyebrow="$x('newsEyebrow')" :title="$x('stayInformed')">
            <x-slot:action><a class="demo-site-link" href="/site/exams/news">{{ $x('seeAllNews') }}</a></x-slot:action>
        </x-kole::section-header>
        <div class="demo-exam-news">
            <x-kole::content-card format="accent" href="/site/exams/article" :title="$x('n'.$featured['n'])" :summary="$x('s'.$featured['n'])">
                <x-slot:media>
                    {{-- news without a photo: the state and the openings over the navy --}}
                    <div class="demo-exam-art" aria-hidden="true">
                        <div class="demo-exam-art-top"><span>{{ tc('Sua Marca') }}</span><span>{{ $x('registrationOpen') }}</span></div>
                        <div class="demo-exam-art-bottom">
                            <div class="demo-exam-art-uf">{{ $featured['uf'] }}</div>
                            <div class="demo-exam-art-n"><b>{{ $number($featured['vacancies']) }}</b><span>{{ $x('vacancies') }}</span></div>
                        </div>
                    </div>
                </x-slot:media>
                <x-slot:tags>
                    <x-kole::badge color="primary" appearance="soft" format="pill" :label="$x($featured['region'])" />
                    <x-kole::badge color="success" appearance="soft" format="pill" :label="$x('vacanciesN', ['n' => $number($featured['vacancies'])])" />
                    <span>{{ $featured['date'] }}</span>
                </x-slot:tags>
            </x-kole::content-card>
            <div class="demo-exam-news-side">
                @foreach ($others as $n)
                    <x-kole::content-card format="compact" href="/site/exams/article" :title="$x('n'.$n['n'])">
                        <x-slot:media>
                            <div class="demo-exam-uf" aria-hidden="true">
                                <b>{{ $n['uf'] }}</b>
                                @if ($n['vacancies'] > 0)
                                    <small>{{ $x('vacanciesN', ['n' => $number($n['vacancies'])]) }}</small>
                                @endif
                            </div>
                        </x-slot:media>
                        <x-slot:tags><span class="demo-site-cat-text">{{ $x($n['region']) }}</span><span>{{ $n['date'] }}</span></x-slot:tags>
                    </x-kole::content-card>
                @endforeach
            </div>
        </div>
    </x-kole::site-section>

    <x-kole::site-section spacing="compact" :label="$x('trending')">
        <div class="demo-site-grid demo-site-grid--320">
            <x-kole::card :title="$x('trending')">
                <x-kole::numbered-list :label="$x('trending')" :items="array_map(fn ($n) => ['title' => $x('n'.$n), 'detail' => DemoSite::EXAM_NEWS[$n - 1]['date'], 'href' => '/site/exams/article'], [8, 3, 5, 2, 6])" />
            </x-kole::card>
            <x-kole::card :title="$x('topHandouts')">
                <x-kole::list variant="no-border" :label="$x('topHandouts')">
                    @foreach ([1, 2, 3, 4] as $n)
                        <x-kole::list-item icon="file-text" href="/site/exams/material">{{ $x('h'.$n) }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
        </div>
    </x-kole::site-section>

    <x-kole::site-section spacing="wide" :label="$x('flashcards')">
        <div class="demo-site-grid demo-site-grid--320">
            <x-kole::cta-banner :title="$x('flashcardsCta')" :description="$x('flashcardsCtaText')">
                <x-slot:actions><x-kole::button :label="$x('seeFlashcards')" size="large" severity="accent" href="/site/exams/flashcards" /></x-slot:actions>
            </x-kole::cta-banner>
            <x-kole::cta-banner color="dark" :title="$x('rankingCta')" :description="$x('rankingCtaText')">
                <x-slot:actions><x-kole::button :label="$x('seeRanking')" size="large" severity="accent" href="/site/exams/ranking" /></x-slot:actions>
            </x-kole::cta-banner>
        </div>
    </x-kole::site-section>
</x-layouts.exams>
