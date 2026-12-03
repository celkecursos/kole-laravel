{{--
    Task list (kole-react's TaskList): mark as done, priority, due date, tags, subtasks and
    assignees on each row; reorders by dragging (mouse, touch and keyboard).

    <x-kole::task-list :tasks="$tasks" reorder :reorder-action="route('tasks.reorder')" complete :complete-action="route('tasks.complete')" />

    Each task: id, title, done, status (open · in-progress · locked · done), priority (low · medium ·
    high · critical), dueDate, tags [['label', 'color']], assignees [['name', 'photo']], subtasks
    ['done', 'total'], href (the title becomes a link to the details).
    `complete`: shows the circle; clicking toggles and fires `kl-complete` ({id, done}); with
    `completeAction` it also POSTs {id, done}. `reorder`: dragging; fires `kl-drop` and, with
    `reorderAction`, POSTs it. `selected`: id of the task open in the details. `now`: "today".
    Slot `emptyActions`: buttons of the empty state. `loading`: skeleton rows.
--}}
@props([
    'tasks' => [],
    'complete' => false,
    'completeAction' => null,
    'reorder' => false,
    'reorderAction' => null,
    'selected' => null,
    'loading' => false,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'now' => null,
    'label' => null,
])
@php
    $tasks = array_values(array_map(fn ($t) => \Celke\Kole\Legacy::keys(is_array($t) ? $t : (array) $t), $tasks instanceof \Illuminate\Support\Collection ? $tasks->all() : (array) $tasks));
    $label ??= __('kole::messages.taskList.label');
    $statuses = ['in-progress' => ['info', 'play'], 'locked' => ['danger', 'lock']];
@endphp
@if ($loading)
    <div {{ $attributes->class(['kl-tasks']) }} aria-busy="true" aria-label="{{ $label }}">
        @foreach ([0, 1, 2, 3] as $i)
            <div class="kl-task kl-task--skeleton">
                <x-kole::skeleton format="circle" width="1.25rem" height="1.25rem" />
                <x-kole::skeleton :width="(60 - $i * 8).'%'" />
            </div>
        @endforeach
    </div>
@elseif (! $tasks)
    <div {{ $attributes->class(['kl-tasks', 'kl-tasks--empty']) }}>
        <x-kole::empty-state :title="$emptyTitle ?? __('kole::messages.taskList.emptyTitle')" :description="$emptyDescription" icon="list-todo">{{ $emptyActions ?? '' }}</x-kole::empty-state>
    </div>
@else
    <div {{ $attributes->class(['kl-tasks', 'kl-tasks--draggable' => $reorder]) }} data-kl-tasks
         @if ($completeAction) data-complete-action="{{ \Celke\Kole\Url::link($completeAction) }}" @endif>
        <x-kole::drag-board :action="$reorderAction">
            <x-kole::drag-column id="tasks" :title="$label">
                @foreach ($tasks as $t)
                    @php
                        $done = (bool) ($t['done'] ?? (($t['status'] ?? null) === 'done'));
                        $status = $statuses[$t['status'] ?? ''] ?? null;
                    @endphp
                    <x-kole::drag-item :id="$t['id']" :name="$t['title']">
                        <div @class(['kl-task', 'is-done' => $done, 'is-selected' => (string) $selected === (string) $t['id'], 'kl-task--clickable' => ! empty($t['href'])]) data-task="{{ $t['id'] }}">
                            @if ($reorder)
                                <x-kole::drag-handle />
                            @endif
                            @if ($complete)
                                <button type="button" role="checkbox" aria-checked="{{ $done ? 'true' : 'false' }}" class="kl-task-check" data-kl-task-check
                                        aria-label="{{ __('kole::messages.taskList.doneName', ['name' => $t['title']]) }}"
                                        title="{{ $done ? __('kole::messages.taskList.reopen') : __('kole::messages.taskList.complete') }}"
                                        data-complete="{{ __('kole::messages.taskList.complete') }}" data-reopen="{{ __('kole::messages.taskList.reopen') }}">
                                    <span data-kl-task-icon="open" @if ($done) hidden @endif>{!! \Celke\Kole\Icons::svg('circle') !!}</span>
                                    <span data-kl-task-icon="done" @unless ($done) hidden @endunless>{!! \Celke\Kole\Icons::svg('circle-check') !!}</span>
                                </button>
                            @endif
                            <div class="kl-task-text">
                                <span class="kl-task-title">
                                    @if (! empty($t['href']))
                                        <a class="kl-task-open" href="{{ \Celke\Kole\Url::link($t['href']) }}" @if ((string) $selected === (string) $t['id']) aria-current="true" @endif>{{ $t['title'] }}</a>
                                    @else
                                        {{ $t['title'] }}
                                    @endif
                                </span>
                                @if (! empty($t['tags']) || $status || ! empty($t['subtasks']['total']))
                                    <span class="kl-task-under">
                                        @if ($status)
                                            <x-kole::status :label="__('kole::messages.kanban.'.$t['status'])" :severity="$status[0]" :icon="$status[1]" />
                                        @endif
                                        @if (! empty($t['subtasks']['total']))
                                            @php $sub = __('kole::messages.kanban.subtasksDone', ['done' => $t['subtasks']['done'] ?? 0, 'total' => $t['subtasks']['total']]); @endphp
                                            <span class="kl-task-sub" title="{{ $sub }}">{!! \Celke\Kole\Icons::svg('list-checks') !!}<span aria-hidden="true">{{ $t['subtasks']['done'] ?? 0 }}/{{ $t['subtasks']['total'] }}</span><span class="kl-sr">{{ $sub }}</span></span>
                                        @endif
                                        @foreach ($t['tags'] ?? [] as $tag)
                                            <x-kole::tag :label="$tag['label']" :color="$tag['color'] ?? 'neutral'" />
                                        @endforeach
                                    </span>
                                @endif
                            </div>
                            <div class="kl-task-meta">
                                @if (! empty($t['priority']))
                                    <x-kole::priority-badge :priority="$t['priority']" compact />
                                @endif
                                @if (! empty($t['dueDate']))
                                    <x-kole::due-badge :due="$t['dueDate']" :done="$done" :now="$now" />
                                @endif
                                @if (! empty($t['assignees']))
                                    <x-kole::avatar-group :people="$t['assignees']" :max="2" size="1.5rem" />
                                @endif
                            </div>
                        </div>
                    </x-kole::drag-item>
                @endforeach
            </x-kole::drag-column>
        </x-kole::drag-board>
    </div>
@endif
