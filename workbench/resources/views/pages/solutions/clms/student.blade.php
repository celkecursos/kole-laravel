{{-- kole-react demo/pages/solutions/clms/Student.tsx (MyCourses): the filter is in the address (?filter=) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $status = C::state('status');
    $watched = C::state('watched');
    $filter = in_array(request('filter'), ['archived', 'discontinued'], true) ? request('filter') : 'active';
    $list = array_filter(C::ENROLLMENTS, fn ($e) => $status[$e['id']] === $filter);
    $count = fn ($s) => count(array_filter(C::ENROLLMENTS, fn ($e) => $status[$e['id']] === $s));
    $last = array_slice(array_reverse($watched), 0, 3);
    $dates = ['2026-12-02', '2026-12-01', '2026-11-30'];
@endphp
<x-clms.layout :title="$x('myCourses')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('myCourses')" icon="play" breadcrumb>{{ $x('hello', ['name' => C::STUDENT['first']]) }}</x-kole::page-header>

        <div class="clms-grid clms-grid--2">
            <x-kole::card :title="$x('lastWatched')" no-body-padding>
                <ul class="clms-rows">
                    @foreach ($last as $i => $id)
                        <li>
                            <span class="clms-dot is-done" aria-hidden="true"><x-kole::icon name="check" /></span>
                            <span class="clms-row-text">
                                <strong>{{ $x($id) }}</strong>
                                <small>{{ C::course(C::ENROLLMENTS[0]) }} · {{ $x('watchedAt', ['date' => C::date($dates[$i])]) }}</small>
                            </span>
                        </li>
                    @endforeach
                </ul>
                <div class="clms-next">
                    <span class="clms-row-text">
                        <small>{{ $x('nextLesson') }}</small>
                        <strong>{{ $x(C::state('current')) }}</strong>
                    </span>
                    <x-kole::button :label="$x('watch')" icon="play" size="small" :href="C::url('/student/lesson/open/'.C::state('current'))" />
                </div>
            </x-kole::card>
            <x-kole::card :title="$x('tips')" class="clms-tip">
                <span class="clms-tip-icon" aria-hidden="true"><x-kole::icon name="sparkles" /></span>
                <h3>{{ $x('tipTitle') }}</h3>
                <p>{{ $x('tipText') }}</p>
                <x-kole::button :label="$x('tipAction')" appearance="outline" severity="secondary" size="small" href="/site/courses" />
            </x-kole::card>
        </div>

        <x-kole::pill-filter :label="$x('filterCourses')" :value="$filter"
                             :options="array_map(fn ($s) => ['value' => $s, 'label' => $x($s).' ('.$count($s).')', 'href' => C::url('/student').($s === 'active' ? '' : '?filter='.$s)], ['active', 'archived', 'discontinued'])" />

        @if (count($list))
            <div class="clms-grid clms-grid--cards">
                @foreach ($list as $e)
                    @php
                        $paying = ($e['badge'] ?? null) === 'awaitingPayment';
                        $archive = $filter === 'archived'
                            ? ['id' => 'unarchive', 'label' => $x('unarchive'), 'icon' => 'archive-restore']
                            : ['id' => 'archive', 'label' => $x('archive'), 'icon' => 'archive'];
                        $archive['attributes'] = ['data-wb-post' => url(C::url('/student/status')), 'data-wb-fields' => e(json_encode(['course' => $e['id'], 'status' => $filter === 'archived' ? 'active' : 'archived']))];
                    @endphp
                    <x-kole::course-card :title="C::course($e)" :subtitle="$x('batch', ['n' => $e['batch']])"
                                         :badge="isset($e['badge']) ? ['label' => $x($e['badge']), 'color' => $paying ? 'warning' : 'success'] : null"
                                         :progress="$paying ? null : ['done' => C::doneOf($e), 'total' => C::totalOf($e)]"
                                         :muted="$paying || $filter === 'discontinued'" :action-label="$paying ? $x('seePayment') : null"
                                         :href="C::url('/student/course/open/'.$e['id'])">
                        @if ($filter !== 'discontinued')
                            <x-slot:actions>
                                <x-kole::dropdown-menu icon="ellipsis" :aria-label="$x('courseActions', ['name' => C::course($e)])" no-arrow appearance="text"
                                                       severity="secondary" size="small" align="end" :items="[$archive]" />
                            </x-slot:actions>
                        @endif
                    </x-kole::course-card>
                @endforeach
            </div>
        @else
            <x-kole::card>
                <x-kole::empty-state :title="$filter === 'archived' ? $x('noArchived') : $x('noDiscontinued')" :description="$filter === 'archived' ? $x('noArchivedText') : null"
                                     :icon="$filter === 'archived' ? 'archive' : 'circle-alert'" />
            </x-kole::card>
        @endif
        @if ($filter === 'discontinued' && count($list))
            <p class="clms-note">{{ $x('discontinuedText') }}</p>
        @endif
    </div>
</x-clms.layout>
