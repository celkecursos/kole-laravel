{{-- kole-react demo/pages/solutions/exams/Flashcards.tsx (Study): the review queue of the day --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $left = E::due();
@endphp
<x-layouts.demo :title="$x('review')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('review')" icon="rotate-ccw" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('back')" icon="arrow-left" appearance="outline" severity="secondary" :href="E::url('/flashcards')" />
            </x-slot:actions>
            {{ E::xp('leftToday', $left) }}
        </x-kole::page-header>
        @component('pages.solutions.exams._study-card', ['done' => $left === 0, 'doneText' => $x('allReviewed')])
            @slot('doneAction')
                <x-kole::button :label="$x('back')" icon="arrow-left" :href="E::url('/flashcards')" />
            @endslot
        @endcomponent
    </div>
</x-layouts.demo>
