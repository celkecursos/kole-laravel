{{-- kole-react demo/pages/solutions/exams/Candidate.tsx (Dashboard): the filter is in the address (?role= &exam=), the server filters and pages --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $myExams = E::state('myExams');
    $f = ['role' => trim((string) request('role', '')), 'exam' => trim((string) request('exam', ''))];
    $list = collect(E::LATEST_EXAMS)->filter(fn ($p) => E::matches($x($p['role']), $f['role']) && E::matches($p['exam'], $f['exam']))->values();
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($list->forPage($page, 5)->values(), $list->count(), 5, $page, ['path' => request()->url(), 'query' => request()->query()]);
@endphp
<x-layouts.demo :title="$x('dashboard')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('dashboard')" icon="layout-grid" breadcrumb>
            {{ $x('hello', ['name' => E::CANDIDATE['first']]) }}
        </x-kole::page-header>

        <div class="exams-grid exams-grid--2">
            <x-kole::card :title="$x('myLatestExams')" no-body-padding>
                <x-kole::list variant="no-border" :label="$x('myLatestExams')">
                    @foreach (array_slice($myExams, 0, 2) as $p)
                        <x-kole::list-item icon="file-text" :title="E::label($p['role'], 'role')" :href="E::url('/ranking')">{{ $p['exam'] }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
                <div class="exams-card-actions">
                    <x-kole::button :label="$x('registerAnswers')" icon="circle-plus" severity="success" size="small" :href="E::url('/answers')" />
                    <x-kole::button :label="$x('seeMyExams', ['n' => count($myExams)])" icon="list" appearance="outline" severity="secondary" size="small" :href="E::url('/my-exams')" />
                </div>
            </x-kole::card>
            <x-kole::card :title="$x('tips')" class="exams-tip">
                <span class="exams-tip-icon" aria-hidden="true">{!! \Celke\Kole\Icons::svg('target') !!}</span>
                <h3>{{ $x('tipTitle') }}</h3>
                <p>{{ $x('tipText') }}</p>
                <x-kole::button :label="$x('studyFlashcards')" icon="layers" appearance="outline" severity="secondary" size="small" :href="E::url('/flashcards')" />
            </x-kole::card>
        </div>

        <x-kole::card :title="$x('latestExams')" no-body-padding>
            <x-slot:tools>
                <x-kole::button :label="$x('registerExam')" icon="circle-plus" severity="success" size="small" :href="E::url('/my-exams/new')" />
            </x-slot:tools>
            <form class="exams-filter" method="GET" action="{{ url(E::url()) }}">
                <x-kole::text-field name="role" :aria-label="$x('roleName')" :placeholder="$x('roleNamePh')" :value="$f['role']" />
                <x-kole::text-field name="exam" :aria-label="$x('examName')" :placeholder="$x('examNamePh')" :value="$f['exam']" />
                <div class="exams-filter-actions">
                    <x-kole::button type="submit" :label="$x('search')" icon="search" />
                    <x-kole::button :label="$x('clear')" icon="trash-2" appearance="outline" severity="secondary" :href="E::url()" />
                </div>
            </form>
            @if ($list->isNotEmpty())
                <x-kole::list variant="no-border" :label="$x('latestExams')">
                    @foreach ($paginator as $p)
                        <x-kole::list-item icon="file-text" :title="$x($p['role'])" :href="E::url('/ranking')">
                            {{ $p['exam'] }}
                            <x-slot:end>{!! \Celke\Kole\Icons::svg('chevron-right') !!}</x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            @else
                <x-kole::empty-state :title="$x('noExamFound')" icon="search" />
            @endif
            @if ($list->count() > 5)
                <x-kole::pagination :paginator="$paginator" embedded />
            @endif
        </x-kole::card>
    </div>
</x-layouts.demo>
