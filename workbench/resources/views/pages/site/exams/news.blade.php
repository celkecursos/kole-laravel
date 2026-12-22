{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsNews): search, state and page are GET (?q=, ?uf=, ?page=); the server filters --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
    $q = trim((string) request('q'));
    $uf = in_array(request('uf'), DemoSite::EXAM_STATES, true) ? request('uf') : 'all';
    $filtered = array_values(array_filter(DemoSite::EXAM_NEWS, fn ($n) => ($uf === 'all' || $n['uf'] === $uf) && ($q === '' || str_contains(mb_strtolower($x('n'.$n['n'])), mb_strtolower($q)))));
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($filtered, ($page - 1) * 6, 6), count($filtered), 6, $page, ['path' => request()->url(), 'query' => request()->except('page')]);
    $link = fn (?string $state) => '/site/exams/news?'.http_build_query(array_filter(['uf' => $state, 'q' => $q ?: null]));
    $home = ['label' => $x('exams'), 'route' => '/site/exams', 'icon' => 'house'];
@endphp
<x-layouts.exams :title="$x('news')">
    <x-kole::site-section background="surface" :label="$x('news')">
        <x-kole::breadcrumb :items="$uf === 'all' ? [$home, ['label' => $x('news')]] : [$home, ['label' => $x('news'), 'route' => '/site/exams/news'], ['label' => $uf]]" />
        <x-kole::section-header :level="1" size="page" :title="$uf === 'all' ? $x('latestNews') : $x('examsIn', ['uf' => $uf])">
            <x-slot:action><x-kole::search-input action="/site/exams/news" :value="$q" :placeholder="$x('searchNews')" /></x-slot:action>
        </x-kole::section-header>
        <x-kole::pill-filter :label="$x('state')" layout="wrap" :value="$uf"
                             :options="array_merge([['value' => 'all', 'label' => $x('all'), 'href' => $link(null)]], array_map(fn ($s) => ['value' => $s, 'label' => $s, 'href' => $link($s)], DemoSite::EXAM_STATES))" />
    </x-kole::site-section>
    <x-kole::site-section spacing="wide" :label="$x('latestNews')">
        <div class="demo-site-list-side">
            <div class="demo-stack">
                @forelse ($paginator as $n)
                    <x-site.exam-news-row :news="$n" />
                @empty
                    <x-kole::empty-state :title="$x('noNews')" :description="$x('noNewsText')" icon="search" />
                @endforelse
                @if (count($filtered) > 6)
                    <x-kole::pagination :paginator="$paginator" />
                @endif
            </div>
            <x-site.exams-sidebar />
        </div>
    </x-kole::site-section>
</x-layouts.exams>
