{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsPosition): only the top five scores are open; from the sixth on, an eye asks to sign in --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
    $position = DemoSite::EXAM_POSITIONS[1];
    $role = $x('role'.$position['role']);
    $page = max(1, (int) request('page', 1));
    $rows = array_map(fn ($i) => ['id' => $id = ($page - 1) * 10 + $i + 1, 'name' => DemoSite::EXAM_CANDIDATES[($id - 1) % 10], 'scores' => DemoSite::EXAM_TOP_SCORES[$id - 1] ?? null], range(0, 9));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($rows, 1326, 10, $page, ['path' => request()->url()]);
@endphp
<x-layouts.exams :title="$role">
    <x-kole::site-section spacing="wide" :label="$x('rankingTitle')">
        <div class="demo-site-list-side">
            <div class="demo-stack">
                <x-kole::breadcrumb :items="[['label' => $x('exams'), 'route' => '/site/exams', 'icon' => 'house'], ['label' => $x('rankingTitle'), 'route' => '/site/exams/ranking'], ['label' => $role]]" />
                <x-kole::section-header :level="1" size="page" :title="$role.' — '.$position['exam']">
                    <x-slot:action><x-kole::button :label="$x('registerAnswers')" icon="plus" href="/login/register" /></x-slot:action>
                </x-kole::section-header>
                <x-kole::stat-group>
                    <x-kole::stat :label="$x('score')" value="-" />
                    <x-kole::stat :label="$x('placement')" value="-" />
                    <x-kole::stat :label="$x('enrolled')" value="12.480" />
                    <x-kole::stat :label="$x('participants')" value="1.326" />
                </x-kole::stat-group>
                <x-kole::alert severity="info" :message="$x('top5Note')" />
                <x-kole::table :label="$x('rankingTitle')" :paginator="$paginator">
                    <x-slot:header>
                        <th class="is-center" style="width: 3.5rem">#</th>
                        <th>{{ $x('candidate') }}</th>
                        <th class="is-center">{{ $x('total') }}</th>
                        @foreach (DemoSite::EXAM_MODULES as $acronym => $key)
                            <th class="is-center" title="{{ $x($key) }}">{{ $acronym }}</th>
                        @endforeach
                    </x-slot:header>
                    @foreach ($rows as $r)
                        <tr>
                            <td class="is-center">{{ $r['id'] }}º</td>
                            <td><span class="demo-exam-candidate"><x-kole::avatar :name="$r['name']" size="2rem" />{{ $r['name'] }}</span></td>
                            <td class="is-center">
                                @if ($r['scores'])
                                    <span class="demo-exam-score"><b>{{ $r['scores']['total'] }}</b><small>{{ $r['scores']['total'] }}%</small></span>
                                @else
                                    <x-kole::button icon="eye" appearance="text" :tooltip="$x('seeScore')" aria-label="{{ $x('seeScore') }}" href="/login" />
                                @endif
                            </td>
                            @foreach (array_keys(DemoSite::EXAM_MODULES) as $i => $acronym)
                                <td class="is-center">
                                    @if ($r['scores'])
                                        {{ number_format($r['scores']['modules'][$i], 2, ',', '.') }}%
                                    @else
                                        <x-kole::button icon="eye" size="small" appearance="text" :tooltip="$x('seeScore')" aria-label="{{ $x('seeScore') }}" href="/login" />
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </x-kole::table>
            </div>
            <x-site.exams-sidebar :rankings="true" />
        </div>
    </x-kole::site-section>
</x-layouts.exams>
