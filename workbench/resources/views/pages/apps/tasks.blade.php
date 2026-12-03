{{--
    kole-react demo/pages/apps/Tasks.tsx. Server side here: the tasks live in the session
    (Workbench\App\Docs\DemoTasks); the view, the deadline and the priority are in the address, and the
    task's panel is a form (?task=id). The search filters the rows in the page.
--}}
@php
    use Workbench\App\Docs\DemoKanban;
    use Workbench\App\Docs\DemoTasks;

    $x = fn (string $k, array $v = []) => t('pages.tasks.texts.'.$k, $v);
    $tasks = DemoTasks::all();
    $view = request('view', 'meu-dia');
    $due = in_array(request('due'), ['overdue', 'today', 'week'], true) ? request('due') : 'all';
    $prio = array_values(array_intersect((array) request('prio', []), ['low', 'medium', 'high']));
    $done = fn ($t) => $t['status'] === 'done';
    $ofView = array_filter($tasks, fn ($t) => DemoTasks::inView($view, $t));
    $count = fn (string $d) => count(array_filter($ofView, fn ($t) => DemoTasks::withinDue($d, $t)));
    $visible = array_values(array_filter($ofView, fn ($t) => DemoTasks::withinDue($due, $t) && (! $prio || in_array($t['priority'], $prio, true))));
    [$kind, $vid] = array_pad(explode(':', $view, 2), 2, null);
    $viewTitle = match ($kind) {
        'meu-dia' => $x('myDay'), 'todas' => t('pages.tasks.title'), 'concluidas' => $x('completed'),
        'list' => tc(DemoTasks::LISTS[$vid][0] ?? ''), default => $x('label', ['name' => tc(DemoKanban::TAGS[$vid][0] ?? '')]),
    };
    // the address with these changes (a null takes the parameter away)
    $url = fn (array $q) => '/apps/tasks?'.http_build_query(array_filter($q + ['view' => $view, 'due' => $due === 'all' ? null : $due, 'prio' => $prio ?: null], fn ($v) => $v !== null));
    $statuses = ['open' => ['neutral', 'circle'], 'in-progress' => ['info', 'play'], 'locked' => ['danger', 'lock'], 'done' => ['success', 'circle-check']];
    $statusName = fn ($s) => __('kole::messages.kanban.'.$s);
    $priorities = ['low' => __('kole::messages.kanban.priorityLow'), 'medium' => __('kole::messages.kanban.priorityMedium'), 'high' => __('kole::messages.kanban.priorityHigh')];
    $rows = array_map(fn ($t) => [
        'id' => $t['id'], 'title' => tc($t['title']), 'done' => $done($t), 'status' => $t['status'], 'priority' => $t['priority'], 'dueDate' => $t['dueDate'] ?? null,
        'tags' => DemoKanban::tags($t['tagIds']), 'assignees' => $t['ownerId'] ? [DemoKanban::person($t['ownerId'])] : [], 'subtasks' => $t['subtasks'] ?? null,
        'href' => $url(['task' => $t['id']]),
    ], $visible);
    $today = \Illuminate\Support\Str::ucfirst(now()->locale(app()->getLocale())->isoFormat('dddd, D [de] MMMM'));
    if (app()->getLocale() === 'en') {
        $today = now()->locale('en')->isoFormat('dddd, MMMM D');
    }
    $usedTags = array_filter(DemoKanban::TAGS, fn ($tag, $id) => collect($tasks)->contains(fn ($t) => in_array($id, $t['tagIds'], true)), ARRAY_FILTER_USE_BOTH);
    $viewItem = fn (string $v, string $label, string $icon, int $n, ?string $color = null) => compact('v', 'label', 'icon', 'n', 'color');
@endphp
<x-layouts.demo :title="t('pages.tasks.title')">
    <div class="demo-tasks" data-wb-tasks-page data-completed="{{ $x('taskCompleted') }}" data-reopened="{{ $x('taskReopened') }}" data-order="{{ $x('taskOrderSaved') }}">
        <nav class="demo-tasks-side" aria-label="{{ $x('taskViews') }}">
            @foreach ([
                [$viewItem('meu-dia', $x('myDay'), 'sun', count(array_filter($tasks, fn ($t) => ! empty($t['myDay']) && ! $done($t)))),
                 $viewItem('todas', t('pages.tasks.title'), 'list-todo', count(array_filter($tasks, fn ($t) => ! $done($t)))),
                 $viewItem('concluidas', $x('completed'), 'circle-check', count(array_filter($tasks, $done)))],
                array_map(fn ($id, $l) => $viewItem('list:'.$id, tc($l[0]), '', count(array_filter($tasks, fn ($t) => ($t['list'] ?? null) === $id && ! $done($t))), $l[1]), array_keys(DemoTasks::LISTS), DemoTasks::LISTS),
            ] as $g => $items)
                @if ($g === 1)<h2 class="demo-tasks-side-title">{{ $x('myLists') }}</h2>@endif
                <ul>
                    @foreach ($items as $it)
                        @php $active = $it['v'] === $view; @endphp
                        <li>
                            <a href="/apps/tasks?view={{ $it['v'] }}" @class(['demo-tasks-view', 'is-active' => $active]) @if ($active) aria-current="page" @endif>
                                @if ($it['color'])<span class="demo-tasks-dot kl-kanban-color--{{ $it['color'] }}" aria-hidden="true"></span>@else<x-kole::icon :name="$it['icon']" class="demo-tasks-icon" />@endif
                                <span class="demo-tasks-view-label">{{ $it['label'] }}</span>
                                @if ($it['n'] > 0)<x-kole::badge color="neutral" appearance="soft" format="pill" :label="(string) $it['n']" />@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
            <h2 class="demo-tasks-side-title">{{ $x('labels') }}</h2>
            <div class="demo-tasks-tags">
                @foreach ($usedTags as $id => [$label, $color])
                    @php $active = $view === 'tag:'.$id; @endphp
                    <a href="/apps/tasks?view={{ $active ? 'todas' : 'tag:'.$id }}" @class(['demo-tasks-tag', 'is-active' => $active]) aria-pressed="{{ $active ? 'true' : 'false' }}"><x-kole::tag :label="tc($label)" :color="$color" /></a>
                @endforeach
            </div>
        </nav>

        <div class="demo-stack demo-tasks-main">
            <x-kole::page-header :title="$viewTitle" :icon="$view === 'meu-dia' ? 'sun' : 'list-todo'" breadcrumb>
                {{ $view === 'meu-dia' ? $x('whatYouPlannedToday', ['day' => $today]) : tc('Arraste pela alça para mudar a ordem.') }}
                <x-slot:actions><x-kole::button :label="$x('newTask')" icon="plus" :href="$url(['task' => 'nova'])" /></x-slot:actions>
            </x-kole::page-header>

            <form class="demo-tasks-new" method="POST" action="{{ route('demo.tasks.add') }}">
                @csrf
                <input type="hidden" name="view" value="{{ $view }}">
                <x-kole::text-field name="title" icon="plus" :placeholder="$x('addTaskPressEnter')" :aria-label="$x('newTaskTitle')" data-wb-needs-text />
                <x-kole::button type="submit" :label="$x('add')" disabled />
            </form>

            <form class="demo-apps-filters" method="GET" action="/apps/tasks" data-wb-autosubmit>
                <input type="hidden" name="view" value="{{ $view }}">
                <x-kole::pill-filter :label="$x('deadline')" :value="$due" layout="scroll" :options="[
                    ['value' => 'all', 'label' => $x('all', ['value' => $count('all')]), 'href' => $url(['due' => null])],
                    ['value' => 'overdue', 'label' => $x('overdue', ['value' => $count('overdue')]), 'href' => $url(['due' => 'overdue'])],
                    ['value' => 'today', 'label' => $x('today', ['value' => $count('today')]), 'href' => $url(['due' => 'today'])],
                    ['value' => 'week', 'label' => $x('week', ['value' => $count('week')]), 'href' => $url(['due' => 'week'])],
                ]" />
                @if ($due !== 'all')<input type="hidden" name="due" value="{{ $due }}">@endif
                <x-kole::select-field name="prio" multiple :placeholder="$x('priority')" :aria-label="$x('priority')" :options="$priorities" :value="$prio" />
                <x-kole::text-field icon="search" :placeholder="$x('searchTasks')" :aria-label="$x('searchTasks')" data-wb-task-search />
            </form>

            <x-kole::task-list :label="$viewTitle" :tasks="$rows" complete :complete-action="route('demo.tasks.complete')" reorder :reorder-action="route('demo.tasks.reorder')"
                               :selected="request('task')"
                               :empty-title="$view === 'meu-dia' ? $x('yourDayFree') : $x('noTasksFound')"
                               :empty-description="$view === 'meu-dia' ? $x('addTasksMyDay') : $x('createTaskChangeFilters')" />
        </div>
    </div>

    @if (request()->has('task'))
        @php
            $task = collect($tasks)->firstWhere('id', request('task'));
            $isNew = ! $task;
            $task ??= ['id' => '', 'title' => '', 'status' => 'open', 'priority' => 'medium', 'tagIds' => [], 'ownerId' => 'ana', 'list' => null, 'myDay' => false, 'dueDate' => null, 'description' => null];
            [$sev, $sicon] = $statuses[$task['status']];
        @endphp
        <x-kole::dialog id="wb-task" appearance="side" size="medium" open :title="$isNew ? $x('newTask') : $x('taskDetails')"
                        :subtitle="$isNew ? null : $x('created', ['value' => DemoKanban::relative($task['createdAt'])])" icon="list-todo" data-wb-close-to="{{ $url([]) }}">
            <form id="wb-task-form" method="POST" action="{{ route('demo.tasks.save') }}" class="demo-apps-form" novalidate>
                @csrf
                <input type="hidden" name="id" value="{{ $task['id'] }}">
                <input type="hidden" name="back" value="{{ $url([]) }}">
                @unless ($isNew)
                    <div class="demo-task-status">
                        <x-kole::status :label="$statusName($task['status'])" :severity="$sev" :icon="$sicon" />
                        <div class="demo-apps-line">
                            @if (! in_array($task['status'], ['in-progress', 'done'], true))
                                <x-kole::button type="submit" name="status_to" value="in-progress" :label="$x('start')" icon="play" appearance="outline" size="small" />
                            @endif
                            @if (! in_array($task['status'], ['locked', 'done'], true))
                                <x-kole::button type="submit" name="status_to" value="locked" :label="$x('block')" icon="lock" appearance="outline" severity="danger" size="small" />
                            @endif
                            @if ($task['status'] === 'done')
                                <x-kole::button type="submit" name="status_to" value="open" :label="$x('reopen')" icon="rotate-cw" appearance="outline" severity="secondary" size="small" />
                            @else
                                <x-kole::button type="submit" name="status_to" value="done" :label="$x('complete')" icon="circle-check" severity="success" size="small" />
                            @endif
                        </div>
                    </div>
                @endunless
                <x-kole::text-field name="title" :label="$x('title')" required :value="tc($task['title'])" :autofocus="$isNew" />
                <x-kole::textarea-field name="description" :label="$x('description')" :placeholder="$x('detailsContextLinks')" :value="$task['description'] ? tc($task['description']) : ''" rows="3" />
                <div class="demo-grid-2 demo-task-fields">
                    <x-kole::select-field name="status" :label="$x('status')" :placeholder="false" :value="$task['status']" :options="collect($statuses)->mapWithKeys(fn ($v, $k) => [$k => $statusName($k)])" />
                    <x-kole::select-field name="priority" :label="$x('priority')" :options="$priorities" :value="$task['priority']" clear-button :placeholder="$x('noPriority')" />
                    <x-kole::date-field name="dueDate" id="wb-task-due" :label="$x('dueDate')" :value="$task['dueDate']" />
                    <x-kole::select-field name="ownerId" :label="$x('assignee')" :options="array_map(fn ($p) => tc($p['name']), DemoKanban::PEOPLE)" :value="$task['ownerId']" clear-button :placeholder="$x('nobody')" />
                    <x-kole::select-field name="list" :label="$x('list')" :options="array_map(fn ($l) => tc($l[0]), DemoTasks::LISTS)" :value="$task['list']" clear-button :placeholder="$x('noList')" />
                    <x-kole::select-field name="tagIds" multiple :label="$x('labels')" :options="array_map(fn ($tg) => tc($tg[0]), DemoKanban::TAGS)" :value="$task['tagIds']" />
                </div>
                <div class="demo-apps-line">
                    @foreach ([[$x('today2'), 0], [$x('tomorrow'), 1], [$x('nextWeek'), 7]] as [$label, $days])
                        <x-kole::button :label="$label" appearance="text" size="small" data-wb-task-due="{{ DemoKanban::day($days) }}" />
                    @endforeach
                </div>
                <x-kole::checkbox-field name="myDay" :label="$x('myDay2')" appearance="switch" :value="! empty($task['myDay'])" />
            </form>
            <x-slot:footer>
                @unless ($isNew)
                    <form method="POST" action="{{ route('demo.tasks.delete', $task['id']) }}" class="kl-form-inline"
                          data-kl-confirm="{{ $x('willDeleted', ['title' => tc($task['title'])]) }}" data-kl-confirm-title="{{ $x('deleteTask') }}" data-kl-confirm-label="{{ tc('Excluir') }}" data-kl-confirm-severity="danger">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="back" value="{{ $url([]) }}">
                        <x-kole::button type="submit" :label="$x('delete')" icon="trash-2" appearance="text" severity="danger" class="demo-apps-footer-left" />
                    </form>
                @endunless
                <x-kole::button :label="$x('cancel')" appearance="outline" severity="secondary" :href="$url([])" />
                <x-kole::button type="submit" form="wb-task-form" :label="$x('save')" icon="save" />
            </x-slot:footer>
        </x-kole::dialog>
    @endif
</x-layouts.demo>
