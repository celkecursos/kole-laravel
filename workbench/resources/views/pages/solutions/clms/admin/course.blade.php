{{--
    kole-react demo/pages/solutions/clms/Admin.tsx (AdminCourse): the modules and lessons are in the session; each
    action (up/down, remove, add) is a POST, and dragging a handle (workbench.js) POSTs the new place.
--}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Illuminate\Support\HtmlString;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $modules = C::adminModules();
    $course = C::state('adminCourse') ?? ['name' => C::course(C::ENROLLMENTS[0]), 'subtitle' => '', 'category' => 'backend', 'status' => 'published'];
    $lessons = array_sum(array_map(fn ($m) => count($m['lessons']), $modules));
    $move = url(C::url('/admin/course/move'));
    $fields = fn (array $v) => e(json_encode($v));
    $icon = fn (string $name) => \Celke\Kole\Icons::svg($name);
@endphp
<x-clms.layout :title="$x('courseEdit')">
    <div class="demo-stack" data-wb-course data-move="{{ $move }}">
        <x-kole::page-header :title="$x('courseEdit')" icon="list" breadcrumb>
            <x-slot:actions><x-kole::button type="submit" form="clms-course-form" :label="$x('save')" icon="check" /></x-slot:actions>
            {{ C::INSTRUCTOR }}
        </x-kole::page-header>
        <x-kole::card :title="$x('courseData')">
            <form id="clms-course-form" class="clms-form clms-form--2" method="POST" action="{{ url(C::url('/admin/course/save')) }}" novalidate>
                @csrf
                <x-kole::text-field name="name" :label="$x('name')" required :value="$course['name']" />
                <x-kole::text-field name="subtitle" :label="$x('subtitle')" :value="$course['subtitle']" />
                <x-kole::select-field name="category" :label="$x('category')" required :value="$course['category']" :placeholder="false"
                                      :options="['backend' => $x('catBackend'), 'frontend' => $x('catFrontend')]" />
                <x-kole::select-field name="status" :label="$x('courseStatus')" required :value="$course['status']" :placeholder="false"
                                      :options="['published' => $x('published'), 'draft' => $x('draft')]" />
            </form>
        </x-kole::card>
        <div class="clms-section-head">
            <div>
                <h2>{{ $x('modulesLessons') }}</h2>
                <p class="clms-note">{{ $x('modulesLessonsText', ['modules' => count($modules), 'lessons' => $lessons]) }}</p>
            </div>
            <form class="clms-inline-add" method="POST" action="{{ url(C::url('/admin/course/module')) }}">
                @csrf
                <x-kole::text-field name="title" :aria-label="$x('moduleName')" :placeholder="$x('moduleName')" />
                <x-kole::button type="submit" :label="$x('newModule')" icon="plus" appearance="outline" />
            </form>
        </div>
        @foreach ($modules as $mi => $m)
            @php
                $title = new HtmlString('<span class="clms-module-title"><span class="clms-drag" draggable="true" role="img" aria-label="'.e($x('dragModule', ['name' => $m['title']]))
                    .'" title="'.e($x('dragModule', ['name' => $m['title']])).'" data-wb-drag-module="'.$mi.'">'.$icon('grip-vertical').'</span>'.e(($mi + 1).'. '.$m['title']).'</span>');
                $subtitle = preg_replace('/^1 [^·]+· /u', '', $x('modulesLessonsText', ['modules' => 1, 'lessons' => count($m['lessons'])]));
            @endphp
            <div class="clms-module" data-wb-module="{{ $mi }}">
                <x-kole::card :title="$title" :subtitle="$subtitle" no-body-padding collapsible>
                    <x-slot:tools>
                        @foreach ([[-1, 'arrow-up', 'moduleUp', $mi === 0], [1, 'arrow-down', 'moduleDown', $mi === count($modules) - 1]] as [$dir, $ic, $key, $off])
                            <button type="button" class="kl-card-tool" @disabled($off) aria-label="{{ $x($key, ['name' => $m['title']]) }}" title="{{ $x($key, ['name' => $m['title']]) }}"
                                    data-wb-post="{{ $move }}" data-wb-fields="{{ json_encode(['type' => 'module', 'from' => $mi, 'to' => $mi + $dir]) }}">{!! $icon($ic) !!}</button>
                        @endforeach
                    </x-slot:tools>
                    <div class="clms-lesson-drop" data-wb-lesson-drop="{{ $mi }}">
                        <x-kole::table :label="$m['title']" :empty="! count($m['lessons'])" :empty-title="$x('newLesson')" empty-icon="play">
                            <x-slot:header>
                                <th scope="col">{{ $x('lesson') }}</th>
                                <th scope="col" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('duration') }}</th>
                                <th scope="col" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('video') }}</th>
                                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
                            </x-slot:header>
                            @foreach ($m['lessons'] as $li => $l)
                                <tr>
                                    <td class="is-featured">
                                        <span class="clms-module-title">
                                            <span class="clms-drag" draggable="true" role="img" aria-label="{{ $x('dragLesson', ['name' => $l['title']]) }}" title="{{ $x('dragLesson', ['name' => $l['title']]) }}"
                                                  data-wb-drag-lesson="{{ $mi }}:{{ $li }}">{!! $icon('grip-vertical') !!}</span>{{ $l['title'] }}
                                        </span>
                                    </td>
                                    <td>{{ $l['minutes'] }} min</td>
                                    <td>
                                        @if ($l['video'])
                                            <x-kole::status :label="$x('videoOk')" severity="success" icon="circle-check" />
                                        @else
                                            <x-kole::status :label="$x('videoMissing')" severity="warning" icon="circle-alert" />
                                        @endif
                                    </td>
                                    <td class="kl-table-col-actions">
                                        <div class="kl-table-actions">
                                            <x-kole::row-action icon="arrow-up" :label="$x('moveUp', ['name' => $l['title']])" method="post" :href="$move.'?'.http_build_query(['type' => 'lesson', 'from' => $mi.':'.$li, 'to' => $mi.':'.max(0, $li - 1)])" />
                                            <x-kole::row-action icon="arrow-down" :label="$x('moveDown', ['name' => $l['title']])" method="post" :href="$move.'?'.http_build_query(['type' => 'lesson', 'from' => $mi.':'.$li, 'to' => $mi.':'.min(count($m['lessons']), $li + 2)])" />
                                            <x-kole::row-action icon="trash-2" :label="$x('removeLesson', ['name' => $l['title']])" severity="danger" method="post" :href="url(C::url('/admin/course/remove')).'?'.http_build_query(['lesson' => $mi.':'.$li])" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </x-kole::table>
                    </div>
                    <form class="clms-inline-add clms-inline-add--card" method="POST" action="{{ url(C::url('/admin/course/lesson')) }}">
                        @csrf
                        <input type="hidden" name="module" value="{{ $mi }}">
                        <x-kole::text-field name="title" :aria-label="$x('lessonTitle')" :placeholder="$x('lessonTitle')" />
                        <x-kole::button type="submit" :label="$x('newLesson')" icon="plus" appearance="text" />
                    </form>
                </x-kole::card>
            </div>
        @endforeach
    </div>
</x-clms.layout>
