{{-- kole-react demo/pages/solutions/clms/Admin.tsx (AdminDashboard) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $open = array_values(array_filter(C::state('questions'), fn ($q) => ! count($q['answers'])));
    $months = ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'];
    $paid = [42, 51, 47, 63, 71, 38];
    $free = [88, 94, 120, 112, 135, 64];
@endphp
<x-clms.layout :title="$x('adminDashboard')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('adminDashboard')" icon="settings" breadcrumb>{{ $x('adminHello') }}</x-kole::page-header>
        <x-kole::stat-group>
            <x-kole::stat :label="$x('activeStudents')" icon="user" color="var(--chart-1)" :value="1284" :change="6.2" :description="$x('vsLastMonth')" :href="C::url('/admin/users')" />
            <x-kole::stat :label="$x('enrollmentsMonth')" icon="plus" color="var(--success-solid)" :value="206" :change="12.5" :description="$x('vsLastMonth')" />
            <x-kole::stat :label="$x('certificatesIssued')" icon="file-text" color="var(--chart-3)" :value="57" :change="-3.4" :description="$x('vsLastMonth')" />
            <x-kole::stat :label="$x('openQuestions')" icon="message-square" color="var(--warning-solid)" :value="count($open)" :description="$x('waitingAnswer')" />
        </x-kole::stat-group>
        <div class="clms-grid clms-grid--admin">
            <x-kole::card>
                <x-kole::line-chart :title="$x('enrollmentsChart')" :description="$x('enrollmentsChartText')"
                                    :data="array_map(fn ($m, $i) => ['month' => $m, 'paid' => $paid[$i], 'free' => $free[$i]], $months, array_keys($months))"
                                    :x-axis="['key' => 'month', 'type' => 'date', 'label' => $x('month')]"
                                    :series="[['key' => 'free', 'label' => $x('freeEnrollments'), 'color' => 'var(--chart-2)'], ['key' => 'paid', 'label' => $x('paid'), 'color' => 'var(--chart-1)']]"
                                    area :height="260" />
            </x-kole::card>
            <x-kole::card :title="$x('waitingAnswer')" no-body-padding>
                @if (count($open))
                    <ul class="clms-rows">
                        @foreach ($open as $q)
                            <li>
                                <x-kole::avatar :name="$q['author']" size="2rem" />
                                <span class="clms-row-text">
                                    <strong>{{ ! empty($q['typed']) ? $q['title'] : $x($q['title']) }}</strong>
                                    <small>{{ $q['author'] }}</small>
                                </span>
                                <x-kole::button :label="$x('answerNow')" size="small" appearance="soft" :href="C::url('/student/forum/open/'.$q['id'])" />
                            </li>
                        @endforeach
                    </ul>
                @else
                    <x-kole::empty-state :title="$x('noTopics')" icon="circle-check" />
                @endif
                <x-slot:footer><x-kole::button :label="$x('seeAll')" appearance="text" icon="arrow-right" icon-position="right" :href="C::url('/student/forum')" /></x-slot:footer>
            </x-kole::card>
        </div>
        <x-kole::card :title="$x('latestUsers')" no-body-padding>
            <ul class="clms-rows">
                @foreach (array_slice(C::users(), 0, 5) as $u)
                    <li>
                        <x-kole::avatar :name="$u['name']" size="2rem" />
                        <span class="clms-row-text"><strong>{{ $u['name'] }}</strong><small>{{ $u['email'] }}</small></span>
                        <span class="clms-note">{{ C::date($u['created']) }}</span>
                    </li>
                @endforeach
            </ul>
            <x-slot:footer><x-kole::button :label="$x('seeAll')" appearance="text" icon="arrow-right" icon-position="right" :href="C::url('/admin/users')" /></x-slot:footer>
        </x-kole::card>
    </div>
</x-clms.layout>
