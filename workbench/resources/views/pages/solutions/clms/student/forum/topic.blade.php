{{-- kole-react demo/pages/solutions/clms/Student.tsx (Topic) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $questions = C::state('questions');
    $q = collect($questions)->firstWhere('id', C::state('topic')) ?? $questions[0];
@endphp
<x-clms.layout :title="$x('topicDiscussion')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('topicDiscussion')" icon="message-square" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('backForum')" icon="arrow-left" appearance="outline" severity="secondary" :href="C::url('/student/forum')" /></x-slot:actions>
        </x-kole::page-header>
        <x-kole::qa-list :questions="C::qa([$q])" :default-expanded="[$q['id']]" :answer-action="url(C::url('/student/answer'))" />
    </div>
</x-clms.layout>
