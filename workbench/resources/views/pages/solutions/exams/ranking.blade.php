{{-- kole-react demo/pages/solutions/exams/Candidate.tsx (Ranking): the competition tab and the page are in the address (?c= &page=); the plan simulated goes to the session --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $plan = E::state('plan');
    $modules = E::MODULES;
    $competition = in_array(request('c'), array_column(E::COMPETITIONS, 'id'), true) ? request('c') : 'ac';
    $total = E::PARTICIPANTS[$competition];
    $page = min(max(1, (int) request('page', 1)), (int) ceil($total / E::RANKING_SIZE));
    $rows = E::rankingPage($competition, $page);
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($rows, $total, E::RANKING_SIZE, $page, ['path' => request()->url(), 'query' => request()->query()]);
    $inTab = $competition === 'ac';
    $own = E::ownRow();
    // what the plan opens: Premium/Basic everything; Free only the total, ±5 places around her
    $inRange = fn ($r) => $plan !== 'free' || ($inTab && abs($r['position'] - E::OWN_POSITION) <= E::FREE_WINDOW);
    $detailed = $plan !== 'free';
    $pct = fn ($v) => E::number($v, 2).'%';
    $competitionName = $x(collect(E::COMPETITIONS)->firstWhere('id', $competition)['name']);
    $basicText = $x('basicText', ['used' => E::BASIC_USED, 'cap' => E::BASIC_CAP]);
@endphp
<x-layouts.demo :title="$x('roleAnalyst')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('roleAnalyst')" icon="chart-column" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('exams')" icon="list" severity="info" :href="E::url()" />
                <x-kole::button :label="$x('myAnswers')" icon="pencil" severity="warning" :href="E::url('/answers')" />
                <x-kole::button :label="$x('editExam')" icon="list-checks" appearance="outline" severity="secondary" :href="E::url('/manager/stages')" />
            </x-slot:actions>
            {{ E::TENDER }}
        </x-kole::page-header>

        <x-kole::stat-group>
            <x-kole::stat :label="$x('score')" icon="star" color="var(--chart-1)" :value="$inTab ? E::number($own['total'], 1) : '-'" />
            <x-kole::stat :label="$x('placement')" icon="chart-column" color="var(--chart-3)" :value="$inTab ? E::OWN_POSITION.'º' : '-'" />
            <x-kole::stat :label="$x('enrolled')" icon="users" color="var(--chart-2)" :value="E::number(E::ENROLLED)" />
            <x-kole::stat :label="$x('participants')" icon="user" color="var(--chart-4)" :value="E::number($total)" />
        </x-kole::stat-group>

        <div class="exams-plan-bar">
            <form method="POST" action="{{ url(E::url('/plan')) }}">
                @csrf
                <x-kole::choice-group name="plan" :label="$x('simulatePlan')" :value="$plan" data-exams-submit
                                      :options="['free' => $x('plan_free'), 'basic' => $x('plan_basic'), 'premium' => $x('plan_premium')]" />
            </form>
            @if ($plan === 'free')
                <x-kole::alert severity="warning" icon="clock" :title="$x('freeTitle')" :message="$x('freeText', ['time' => '11:00', 'n' => E::FREE_WINDOW])">
                    <x-slot:actions><x-kole::button :label="$x('seePlans')" size="small" severity="accent" :href="E::url('/plan')" /></x-slot:actions>
                </x-kole::alert>
            @elseif ($plan === 'basic')
                <x-kole::alert severity="info" icon="eye" :title="$x('basicTitle')">
                    <span class="exams-cap">
                        {{ $basicText }}
                        <x-kole::progress :value="E::BASIC_USED / E::BASIC_CAP * 100" height="xs" :label="$basicText" />
                    </span>
                    <x-slot:actions><x-kole::button :label="$x('seePlans')" size="small" severity="accent" :href="E::url('/plan')" /></x-slot:actions>
                </x-kole::alert>
            @else
                <x-kole::alert severity="success" icon="circle-check" :title="$x('premiumTitle')" :message="$x('premiumText')" />
            @endif
        </div>

        <x-kole::tabs id="exams-competition" :label="$x('competitionTypes')" variant="underline" align="start" :active="$competition"
                      :tabs="array_map(fn ($c) => ['value' => $c['id'], 'label' => $c['acronym'], 'href' => E::url('/ranking').($c['id'] === 'ac' ? '' : '?c='.$c['id'])], E::COMPETITIONS)" />

        <p class="exams-narrow-note">{!! \Celke\Kole\Icons::svg('info') !!} {{ $x('narrowNote') }}</p>

        <div class="kl-table-card exams-ranking">
            <div class="kl-table-scroll" tabindex="0" role="region" aria-label="{{ $x('rankingOf', ['name' => $competitionName]) }}">
                <table class="kl-table kl-table--grid">
                    <thead>
                        <tr class="exams-group-row">
                            <th colspan="3" aria-hidden="true"></th>
                            <th scope="colgroup" colspan="{{ count($modules) }}">{{ $x('examMorning') }}</th>
                            <th aria-hidden="true"></th>
                        </tr>
                        <tr>
                            <th scope="col" class="is-center">#</th>
                            <th scope="col">{{ $x('candidate') }}</th>
                            <th scope="col" class="is-center">{{ $x('total') }}</th>
                            @foreach ($modules as $m)
                                <th scope="col" class="is-center" title="{{ $x($m['name']) }}">{{ $m['acronym'] }}</th>
                            @endforeach
                            <th scope="col" class="is-center">{{ $x('action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $r)
                            @php $open = $inRange($r); @endphp
                            <tr @class(['is-reproved' => $r['reproved'], 'is-own' => ! $r['reproved'] && $r['own']]) @if ($r['own']) aria-current="true" @endif>
                                <td class="is-center exams-pos">{{ $r['position'] }}º</td>
                                <td>
                                    <span class="exams-candidate">
                                        <x-kole::avatar :name="$r['name']" size="2rem" />
                                        <span>
                                            {{ $r['name'] }}
                                            @if ($r['own'])
                                                <x-kole::badge color="primary" appearance="soft" format="pill" size="small" :label="$x('you')" />
                                            @endif
                                        </span>
                                    </span>
                                </td>
                                <td class="is-center">
                                    @if ($open)
                                        <span class="exams-score"><b>{{ E::number($r['total'], 1) }}</b><small>{{ $pct($r['total'] / E::maxScore() * 100) }}</small></span>
                                    @else
                                        <x-kole::button icon="eye" size="small" appearance="text" :tooltip="$x('seeScore')" :aria-label="$x('seeScore')" :href="E::url('/plan')" />
                                    @endif
                                </td>
                                @foreach ($r['modules'] as $i => $s)
                                    <td @class(['is-center', 'is-failed' => $r['reproved'] === $modules[$i]['id']])>
                                        @if ($open && $detailed)
                                            <span class="exams-score">
                                                <b>{{ E::number($s['points'], 1) }}</b>
                                                <span class="exams-hits" aria-label="{{ $x('hitsLabel', ['hits' => $s['hits'], 'errors' => $s['errors'], 'blank' => $s['blank']]) }}"><span class="is-hit">{{ $s['hits'] }}</span>|<span class="is-error">{{ $s['errors'] }}</span>|<span class="is-blank">{{ $s['blank'] }}</span></span>
                                                <small>{{ $pct($s['percent']) }}</small>
                                            </span>
                                        @else
                                            <x-kole::button icon="eye" size="small" appearance="text" :tooltip="$x('seeScore')" :aria-label="$x('seeScore')" :href="E::url('/plan')" />
                                        @endif
                                    </td>
                                @endforeach
                                <td class="is-center">
                                    @unless ($r['own'])
                                        <form method="POST" action="{{ url(E::url('/report')) }}" data-kl-confirm="{{ $x('reportText', ['name' => $r['name']]) }}"
                                              data-kl-confirm-title="{{ $x('reportTitle') }}" data-kl-confirm-label="{{ $x('report') }}" data-kl-confirm-severity="warning">
                                            @csrf
                                            <x-kole::button type="submit" icon="flag" size="small" appearance="text" severity="danger" :tooltip="$x('reportFake')" :aria-label="$x('reportFakeOf', ['name' => $r['name']])" />
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-kole::pagination :paginator="$paginator" embedded />
        </div>
        <ul class="exams-legend" aria-label="{{ $x('legend') }}">
            <li><span class="exams-swatch is-own" aria-hidden="true"></span> {{ $x('legendOwn') }}</li>
            <li><span class="exams-swatch is-reproved" aria-hidden="true"></span> {{ $x('legendReproved') }}</li>
            <li><span class="exams-hits"><span class="is-hit">{{ $x('hits') }}</span>|<span class="is-error">{{ $x('errors') }}</span>|<span class="is-blank">{{ $x('blank') }}</span></span></li>
        </ul>
    </div>
</x-layouts.demo>
