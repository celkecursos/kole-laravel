{{-- kole-react demo/pages/solutions/clms/Student.tsx (CourseLessons) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $e = C::enrollment();
    $total = count(C::lessonIds());
    $done = count(C::state('watched'));
@endphp
<x-clms.layout :title="C::course($e)">
    <div class="demo-stack">
        <x-kole::page-header :title="C::course($e)" icon="list" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('classForum')" icon="message-square" appearance="outline" severity="secondary" :href="C::url('/student/forum')" />
                <x-kole::dropdown-menu :label="$x('actions')" align="end" :items="[
                    ['id' => 'download', 'label' => $x('downloadModule'), 'icon' => 'download', 'attributes' => ['data-kl-toast' => e(json_encode(['severity' => 'info', 'title' => $x('downloadStarted'), 'detail' => $x(C::MODULES[1]['id'])], JSON_UNESCAPED_UNICODE))]],
                    ['id' => 'restart', 'label' => $x('restart'), 'icon' => 'rotate-ccw', 'destructive' => true, 'attributes' => [
                        'data-kl-confirm-title' => $x('restartTitle'), 'data-kl-confirm' => $x('restartText'), 'data-kl-confirm-severity' => 'danger', 'data-kl-confirm-label' => $x('restart'),
                        'data-wb-post' => url(C::url('/student/restart')),
                    ]],
                ]" />
            </x-slot:actions>
            {{ $x('batch', ['n' => $e['batch']]) }}
        </x-kole::page-header>

        <div class="clms-lessons-layout">
            <x-kole::lesson-list :modules="C::modules()" :current="C::state('current')" :toggle-action="url(C::url('/student/watched'))" />
            <x-kole::card :title="$x('progress')" class="clms-side">
                <div class="clms-progress-big">
                    <strong>{{ round($done / $total * 100) }}%</strong>
                    <span>{{ $x('lessonsWatched', ['done' => $done, 'total' => $total]) }}</span>
                </div>
                <x-kole::progress :value="$done / $total * 100" height="sm" :color="$done === $total ? 'success' : 'primary'" :label="$x('lessonsWatched', ['done' => $done, 'total' => $total])" />
                <p class="clms-note">{{ $x('certificateProgress') }}</p>
                <x-kole::button :label="$x('watch')" icon="play" block :href="C::url('/student/lesson')" />
            </x-kole::card>
        </div>
    </div>
</x-clms.layout>
