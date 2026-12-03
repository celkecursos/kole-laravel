{{-- kole-react demo/pages/solutions/clms/Student.tsx (StudentProfile) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $done = count(array_filter(C::ENROLLMENTS, fn ($e) => C::doneOf($e) >= C::totalOf($e) && ! isset($e['badge'])));
    $lessons = array_sum(array_map(fn ($e) => ($e['badge'] ?? null) === 'awaitingPayment' ? 0 : C::doneOf($e), C::ENROLLMENTS));
    $mine = count(array_filter(C::state('questions'), fn ($q) => $q['author'] === C::STUDENT['name']));
    $points = 1240;
    $challenges = [['ch1', 7, 10], ['ch2', min(3, $mine), 3], ['ch3', 1, 1]];
@endphp
<x-clms.layout :title="$x('profile')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('profile')" icon="user" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('editProfile')" icon="pencil" appearance="outline" severity="secondary" :data-kl-toast="json_encode(['severity' => 'info', 'title' => $x('editProfile')], JSON_UNESCAPED_UNICODE)" /></x-slot:actions>
        </x-kole::page-header>
        <div class="clms-profile">
            <x-kole::card class="clms-profile-card">
                <x-kole::avatar :name="C::STUDENT['name']" size="5rem" />
                <h2>{{ C::STUDENT['name'] }}</h2>
                <p class="clms-note">{{ C::STUDENT['email'] }} · {{ $x('studentRole') }}</p>
                <h3>{{ $x('aboutMe') }}</h3>
                <p>{{ $x('aboutText') }}</p>
            </x-kole::card>
            <div class="demo-stack">
                <x-kole::stat-group>
                    <x-kole::stat :label="$x('coursesDone')" icon="circle-check" color="var(--success-solid)" :value="(string) $done" />
                    <x-kole::stat :label="$x('lessonsWatchedStat')" icon="play" color="var(--chart-1)" :value="(string) $lessons" />
                    <x-kole::stat :label="$x('questionsAsked')" icon="message-square" color="var(--chart-3)" :value="(string) $mine" />
                </x-kole::stat-group>
                <x-kole::card :title="$x('club')" :subtitle="$x('clubText')">
                    <div class="clms-progress-big">
                        <strong>{{ $x('points', ['n' => Format::number($points)]) }}</strong>
                        <span>{{ $x('pointsToNext', ['n' => 260]) }}</span>
                    </div>
                    <x-kole::progress :value="$points / 1500 * 100" height="sm" color="accent" :label="$x('pointsToNext', ['n' => 260])" />
                    <h3 class="clms-subtitle">{{ $x('challenges') }}</h3>
                    <ul class="clms-challenges">
                        @foreach ($challenges as [$k, $n, $of])
                            <li>
                                <span>{{ $x($k) }}</span>
                                <x-kole::progress :value="$n / $of * 100" height="xs" :color="$n >= $of ? 'success' : 'primary'" show-value="end" :label="$x($k)" :format="$n.'/'.$of" />
                            </li>
                        @endforeach
                    </ul>
                </x-kole::card>
            </div>
        </div>
    </div>
</x-clms.layout>
