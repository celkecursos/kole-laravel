{{-- kole-react demo/pages/solutions/exams/Candidate.tsx (MyExams): the search is in the address (?q=) --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $q = trim((string) request('q', ''));
    $list = array_filter(E::state('myExams'), fn ($p) => E::matches(E::label($p['role'], 'role').' '.$p['exam'], $q));
@endphp
<x-layouts.demo :title="$x('myExams')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('myExams')" icon="file-text" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('exams')" icon="list" severity="info" :href="E::url()" />
            </x-slot:actions>
        </x-kole::page-header>
        <x-kole::card no-body-padding>
            <form class="exams-filter exams-filter--one" method="GET" action="{{ url(E::url('/my-exams')) }}">
                <x-kole::text-field name="q" :aria-label="$x('searchMyExams')" :placeholder="$x('searchMyExams')" :value="$q" />
                <div class="exams-filter-actions">
                    <x-kole::button type="submit" :label="$x('search')" icon="search" />
                    <x-kole::button :label="$x('clear')" icon="trash-2" appearance="outline" severity="secondary" :href="E::url('/my-exams')" />
                </div>
            </form>
            @if ($list)
                <x-kole::list variant="no-border" :label="$x('myExams')">
                    @foreach ($list as $p)
                        <x-kole::list-item icon="file-text" :title="E::label($p['role'], 'role')" :href="E::url('/ranking')">
                            {{ $p['exam'] }}
                            <x-slot:end>{!! \Celke\Kole\Icons::svg('chevron-right') !!}</x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            @else
                <x-kole::empty-state :title="$x('noAnswersRegistered')" icon="file-text" />
            @endif
        </x-kole::card>
    </div>
</x-layouts.demo>
