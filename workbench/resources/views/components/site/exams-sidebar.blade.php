{{-- Right column of the public exams pages (kole-react SiteExams.tsx ExamsSidebar): regions and the most viewed lists. --}}
@props(['recent' => false, 'rankings' => false])
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
@endphp
<aside class="demo-site-side" aria-label="{{ $x('moreNews') }}">
    <x-kole::card :title="$x('region')">
        <div class="demo-line">
            @foreach (DemoSite::EXAM_REGIONS as $r)
                <x-kole::button :label="$x($r)" size="small" severity="secondary" appearance="outline" :href="$rankings ? '/site/exams/ranking?region='.$r : '/site/exams/news'" />
            @endforeach
        </div>
    </x-kole::card>
    @if ($rankings)
        <x-kole::card :title="$x('recentRankings')">
            <x-kole::list variant="no-border" :label="$x('recentRankings')">
                @foreach (array_filter(DemoSite::EXAM_POSITIONS, fn ($p) => $p['date'] && ! $p['upcoming']) as $p)
                    <x-kole::list-item :title="$x('role'.$p['role'])" href="/site/exams/ranking-position" :active="$p['id'] === 2">{{ $p['exam'] }}</x-kole::list-item>
                @endforeach
            </x-kole::list>
        </x-kole::card>
    @else
        <x-kole::card :title="$x('mostAccessed')">
            <x-kole::numbered-list size="compact" :label="$x('mostAccessed')" :items="array_map(fn ($n) => ['title' => $x('n'.$n), 'href' => '/site/exams/article'], [8, 3, 5, 2])" />
        </x-kole::card>
        <x-kole::card :title="$x('topHandouts')">
            <x-kole::list variant="no-border" :label="$x('topHandouts')">
                @foreach ([1, 2, 3, 4] as $n)
                    <x-kole::list-item icon="file-text" href="/site/exams/material">{{ $x('h'.$n) }}</x-kole::list-item>
                @endforeach
            </x-kole::list>
        </x-kole::card>
        @if ($recent)
            <x-kole::card :title="$x('mostRecent')">
                <x-kole::list variant="no-border" :label="$x('mostRecent')">
                    @foreach (array_slice(DemoSite::EXAM_NEWS, 1, 4) as $n)
                        <x-kole::list-item href="/site/exams/article">{{ $x('n'.$n['n']) }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-kole::card>
        @endif
    @endif
</aside>
