{{-- kole-react demo/pages/site/SiteCourses.tsx (Courses): the search and the category are in the address (?q=, ?category=); the server filters --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteCourses.texts.'.$k, $v);
    $search = trim((string) request('q', ''));
    $category = in_array(request('category'), ['backend', 'frontend', 'database'], true) ? request('category') : 'all';
    $filtered = array_filter(DemoSite::COURSES, fn ($c) => ($category === 'all' || $c['category'] === $category)
        && ($search === '' || str_contains(mb_strtolower($x('c'.$c['n'])), mb_strtolower($search))));
    $popular = array_filter(DemoSite::COURSES, fn ($c) => $c['popular']);
    $pill = fn ($c) => '/site/courses?'.http_build_query(array_filter(['category' => $c === 'all' ? null : $c, 'q' => $search ?: null]));
@endphp
<x-layouts.site :title="$x('courses')">
    <x-kole::site-section background="surface" :label="$x('courses')">
        <x-kole::breadcrumb :items="[['label' => t('pages.site.texts.home'), 'route' => '/site', 'icon' => 'house'], ['label' => $x('courses')]]" />
        <x-kole::section-header :level="1" size="page" :title="$x('courses')" :description="$x('coursesDescription')">
            <x-slot:action><x-kole::search-input action="/site/courses" :value="$search" :placeholder="$x('searchCourses')" /></x-slot:action>
        </x-kole::section-header>
        <x-kole::pill-filter :label="$x('category')" layout="scroll" :value="$category"
                             :options="array_map(fn ($c) => ['value' => $c, 'label' => $x($c), 'href' => $pill($c)], ['all', 'backend', 'frontend', 'database'])" />
    </x-kole::site-section>
    @if ($category === 'all' && $search === '')
        <x-kole::site-section :label="$x('mostWanted')">
            <x-kole::section-header :title="$x('mostWanted')" />
            <div class="demo-site-grid demo-site-grid--300">
                @foreach ($popular as $c)
                    <x-site.course-card :course="$c" />
                @endforeach
            </div>
        </x-kole::site-section>
    @endif
    <x-kole::site-section spacing="wide" :label="$x('allCourses')">
        <x-kole::section-header :title="$x('allCourses')" />
        @if (count($filtered))
            <div class="demo-site-grid demo-site-grid--260">
                @foreach ($filtered as $c)
                    <x-site.course-card :course="$c" />
                @endforeach
            </div>
        @else
            <x-kole::empty-state :title="$x('noCourses')" :description="$x('noCoursesText')" icon="search" />
        @endif
    </x-kole::site-section>
    <x-kole::site-section spacing="wide" :label="$x('freeMaterial')">
        <x-kole::cta-banner :title="$x('notSureWhere')" :description="$x('notSureWhereText')">
            <x-slot:actions><x-kole::button :label="$x('getFreeMaterial')" size="large" severity="accent" href="/site/free-material" /></x-slot:actions>
        </x-kole::cta-banner>
    </x-kole::site-section>
</x-layouts.site>
