{{-- kole-react demo/pages/solutions/exams/Flashcards.tsx (Statistics): the days come already formatted (dd/mm) as categories --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $daily = array_map(fn ($v, $i) => ['day' => E::short(E::dayFrom($i - 29)), 'reviews' => $v, 'minutes' => E::DAILY_MINUTES[$i]], E::DAILY_REVIEWS, array_keys(E::DAILY_REVIEWS));
    $weeks = array_map(fn ($v, $i) => ['week' => E::short(E::dayFrom(($i - 7) * 7 - 2)), 'retention' => $v], E::WEEKLY_RETENTION, array_keys(E::WEEKLY_RETENTION));
    $forecast = array_map(fn ($v, $i) => ['day' => $i === 0 ? $x('today') : E::short(E::dayFrom($i)), 'cards' => $v], E::FORECAST, array_keys(E::FORECAST));
    $dayAxis = ['key' => 'day', 'type' => 'category', 'label' => $x('day')];
@endphp
<x-layouts.demo :title="$x('myStatistics')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('myStatistics')" icon="chart-column" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('back')" icon="arrow-left" appearance="outline" severity="secondary" :href="E::url('/flashcards')" />
            </x-slot:actions>
        </x-kole::page-header>
        <x-kole::stat-group>
            <x-kole::stat :label="$x('cardsInReview')" icon="layers" color="var(--chart-1)" :value="E::number(342)" />
            <x-kole::stat :label="$x('forToday')" icon="calendar" color="var(--chart-4)" value="12" />
            <x-kole::stat :label="$x('retention')" icon="target" color="var(--success-solid)" value="86%" />
            <x-kole::stat :label="$x('averageEase')" icon="trending-up" color="var(--chart-3)" :value="E::number(2.48, 2)" />
            <x-kole::stat :label="$x('averageTime')" icon="clock" color="var(--chart-2)" value="9 s" />
            <x-kole::stat :label="$x('studyTime30')" icon="history" color="var(--chart-5)" value="6 h 40 min" :description="$x('todayTime', ['time' => '18 min'])" />
        </x-kole::stat-group>

        <div class="exams-grid exams-grid--2">
            <x-kole::card :title="$x('reviewsPerDay')" :subtitle="$x('reviewsPerDayText')">
                <x-kole::bar-chart :title="$x('reviewsPerDay')" :legend="false" :height="220" :data="$daily" :x-axis="$dayAxis" :series="[['key' => 'reviews', 'label' => $x('reviews')]]" />
            </x-kole::card>
            <x-kole::card :title="$x('studyPerDay')" :subtitle="$x('studyPerDayText')">
                <x-kole::bar-chart :title="$x('studyPerDay')" :legend="false" :height="220" :data="$daily" :x-axis="$dayAxis" :y-axis="['unit' => 'min']"
                                   :series="[['key' => 'minutes', 'label' => $x('minutes'), 'color' => 'var(--chart-3)']]" />
            </x-kole::card>
            <x-kole::card :title="$x('retentionPerWeek')" :subtitle="$x('retentionPerWeekText')">
                <x-kole::line-chart :title="$x('retentionPerWeek')" :legend="false" :height="220" points :data="$weeks" :x-axis="['key' => 'week', 'type' => 'category', 'label' => $x('weekOf')]"
                                    :y-axis="['unit' => '%', 'min' => 0, 'max' => 100]" :series="[['key' => 'retention', 'label' => $x('retention'), 'color' => 'var(--success-solid)']]" />
            </x-kole::card>
            <x-kole::card :title="$x('forecast')" :subtitle="$x('forecastText')">
                <x-kole::bar-chart :title="$x('forecast')" :legend="false" :height="220" :data="$forecast" :x-axis="$dayAxis" :series="[['key' => 'cards', 'label' => $x('cardsLabel'), 'color' => 'var(--chart-4)']]" />
            </x-kole::card>
        </div>

        <x-kole::card :title="$x('slowestCards')" :subtitle="$x('slowestCardsText')" no-body-padding>
            <x-kole::list variant="no-border" :label="$x('slowestCards')">
                @foreach (E::SLOWEST as $s)
                    <x-kole::list-item icon="clock" :title="$x($s['front'])">
                        {{ E::xp('answers', $s['answers']) }}
                        <x-slot:end><strong class="exams-slow">{{ $s['seconds'] }} s</strong></x-slot:end>
                    </x-kole::list-item>
                @endforeach
            </x-kole::list>
        </x-kole::card>
        <x-kole::alert severity="info" :message="$x('statsNote')" />
    </div>
</x-layouts.demo>
