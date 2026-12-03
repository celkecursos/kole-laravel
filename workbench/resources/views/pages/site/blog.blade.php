{{-- kole-react demo/pages/site/Site.tsx (Blog) — search, category and page are GET (?q=, ?cat=, ?page=) --}}
@php
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $posts = \Workbench\App\Docs\DemoSite::posts();
    $cats = ['all' => tc('Todos'), 'guides' => tc('Guias'), 'tips' => tc('Dicas'), 'news' => tc('Novidades'), 'caseStudies' => tc('Cases')];
    $cat = array_key_exists(request('cat'), $cats) ? request('cat') : 'all';
    $q = trim((string) request('q'));
    $filtered = array_values(array_filter(array_slice($posts, 1), fn ($p) => ($cat === 'all' || $p['cat'] === $s($cat)) && ($q === '' || str_contains(mb_strtolower($p['title']), mb_strtolower($q)))));
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($filtered, ($page - 1) * 6, 6), count($filtered), 6, $page, ['path' => request()->url(), 'query' => request()->except('page')]);
    $link = fn (array $p) => '?'.http_build_query(array_filter($p + ['q' => $q ?: null, 'cat' => $cat === 'all' ? null : $cat], fn ($v) => $v !== null));
@endphp
<x-layouts.site :title="$s('blog')">
    <x-kole::site-section background="surface" :label="$s('blogFilters')">
        <x-kole::breadcrumb :items="[['label' => $s('home'), 'route' => '/site', 'icon' => 'house'], ['label' => $s('blog')]]" />
        <x-kole::section-header :level="1" size="page" :title="$s('blog')">
            <x-slot:action><x-kole::search-input :value="$q" :placeholder="$s('searchBlog')" /></x-slot:action>
        </x-kole::section-header>
        <x-kole::pill-filter :label="$s('category')" layout="scroll" :value="$cat"
                             :options="array_map(fn ($k, $label) => ['value' => $k, 'label' => $label, 'href' => $link(['cat' => $k === 'all' ? null : $k])], array_keys($cats), $cats)" />
    </x-kole::site-section>
    <x-kole::site-section spacing="wide" :label="$s('posts')">
        <div class="demo-site-list-side">
            <div class="demo-stack">
                <x-kole::content-card format="horizontal" :level="2" href="/site/blog/post-sidebar" :title="$s('featuredPostTitleClear')" :summary="$s('twoLineSummaryContent')">
                    <x-slot:media><x-site.img :legend="$s('featuredImage')" /></x-slot:media>
                    <x-slot:tags><x-kole::badge color="accent" format="pill" :label="$s('featured')" /><x-kole::badge color="primary" appearance="soft" format="pill" :label="$posts[0]['cat']" /></x-slot:tags>
                    <x-slot:footer>{{ tc('Nome do autor · 05/11/2026 · 6 min de leitura') }}</x-slot:footer>
                </x-kole::content-card>
                @if ($paginator->count())
                    <div class="demo-site-grid demo-site-grid--260">
                        @foreach ($paginator as $p)
                            <x-kole::content-card href="/site/blog/post" :title="tc($p['title'])">
                                <x-slot:media><x-site.img /></x-slot:media>
                                <x-slot:tags><span class="demo-site-cat-text">{{ $p['cat'] }}</span><span>{{ $p['date'] }}</span></x-slot:tags>
                            </x-kole::content-card>
                        @endforeach
                    </div>
                @else
                    <x-kole::empty-state :title="$s('noPostsCategoryYet')" icon="file-text" />
                @endif
                @if (count($filtered) > 6)
                    <x-kole::pagination :paginator="$paginator" />
                @endif
            </div>
            <x-site.blog-sidebar />
        </div>
    </x-kole::site-section>
</x-layouts.site>
