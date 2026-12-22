{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsRanking): search and region are GET (?q=, ?region=); the server filters --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
    $q = trim((string) request('q'));
    $region = in_array(request('region'), DemoSite::EXAM_REGIONS, true) ? request('region') : 'all';
    $rows = array_filter(DemoSite::EXAM_POSITIONS, fn ($p) => ($region === 'all' || $p['region'] === $region)
        && ($q === '' || str_contains(mb_strtolower($p['exam'].' '.$x('role'.$p['role'])), mb_strtolower($q))));
    $link = fn (?string $r) => '/site/exams/ranking?'.http_build_query(array_filter(['region' => $r, 'q' => $q ?: null]));
@endphp
<x-layouts.exams :title="$x('rankingTitle')">
    <x-kole::site-section background="surface" :label="$x('rankingTitle')">
        <x-kole::breadcrumb :items="[['label' => $x('exams'), 'route' => '/site/exams', 'icon' => 'house'], ['label' => $x('rankingTitle')]]" />
        <x-kole::section-header :level="1" size="page" :title="$x('rankingTitle')" :description="$x('rankingDescription')">
            <x-slot:action><x-kole::search-input action="/site/exams/ranking" :value="$q" :placeholder="$x('searchRanking')" /></x-slot:action>
        </x-kole::section-header>
        <x-kole::pill-filter :label="$x('filterRegion')" layout="wrap" :value="$region"
                             :options="array_merge([['value' => 'all', 'label' => $x('allRegions'), 'href' => $link(null)]], array_map(fn ($r) => ['value' => $r, 'label' => $x($r), 'href' => $link($r)], DemoSite::EXAM_REGIONS))" />
    </x-kole::site-section>
    <x-kole::site-section spacing="wide" :label="$x('rankingTitle')">
        <x-kole::table :label="$x('rankingTitle')" :empty="! count($rows)" :empty-title="$x('noPositions')" :empty-description="$x('noPositionsText')" empty-icon="search">
            <x-slot:header>
                <th>{{ $x('exam') }}</th>
                <th>{{ $x('region') }}</th>
                <th class="is-right">{{ $x('candidates') }}</th>
                <th>{{ $x('examDate') }}</th>
                <th class="kl-table-col-actions"><span class="kl-sr">{{ $x('seeRankingShort') }}</span></th>
            </x-slot:header>
            @foreach ($rows as $p)
                <tr data-kl-row data-href="/site/exams/ranking-position">
                    <td class="is-featured">{{ $p['exam'] }}<span class="demo-exam-sub">{{ $x('role'.$p['role']) }}</span></td>
                    <td><x-kole::badge color="neutral" appearance="soft" format="pill" :label="$x($p['region'])" /></td>
                    <td class="is-right">{{ number_format($p['candidates'], 0, ',', '.') }}</td>
                    <td>
                        @if ($p['date'])
                            <span @class(['demo-exam-date', 'demo-exam-date--past' => ! $p['upcoming']])><small>{{ $x($p['upcoming'] ? 'examOn' : 'appliedOn') }}</small><b>{{ $p['date'] }}</b></span>
                        @else
                            <span class="demo-exam-sub">{{ $x('toBeDefined') }}</span>
                        @endif
                    </td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::button :label="$x('seeRankingShort')" size="small" severity="secondary" appearance="outline" href="/site/exams/ranking-position" aria-label="{{ $x('seeRankingOf', ['role' => $x('role'.$p['role'])]) }}" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </x-kole::site-section>
</x-layouts.exams>
