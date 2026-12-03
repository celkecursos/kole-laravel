{{--
    Kanban card (kole-react's KanbanCard): cover, tags, title, description, priority, due date,
    subtasks, counters and assignees.

    <x-kole::kanban-card title="Layout da página inicial" priority="critical" :due-date="$task->due"
                         :tags="[['label' => 'Design', 'color' => 'chart-4']]" :subtasks="['done' => 2, 'total' => 4]"
                         :assignees="[['name' => 'Ana Souza']]" :href="route('tasks.show', $task)" />

    `cover`: image URL. `color`: colored stripe on the left. `done`: the deadline turns green.
    `href`: the title (and the cover) open the details. Slots: `extra` (below the title, e.g. a
    deal's value) and `actions` (top corner, e.g. a dropdown-menu). `handle`: the drag button
    (the kanban turns it on).
--}}
@props([
    'title' => '',
    'description' => null,
    'cover' => null,
    'tags' => [],
    'priority' => null,
    'dueDate' => null,
    'done' => false,
    'subtasks' => null,
    'attachments' => 0,
    'comments' => 0,
    'assignees' => [],
    'color' => null,
    'href' => null,
    'handle' => false,
    'now' => null,
])
@php
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasTools = $handle || $hasActions;
    $hasFooter = $priority || $dueDate || $attachments || $comments || $assignees;
    $cover = $cover ? \Celke\Kole\Url::image($cover) : null;
@endphp
<article {{ $attributes->class(['kl-kanban-card', 'kl-kanban-card--color kl-kanban-color--'.$color => $color, 'kl-kanban-card--clickable' => $href, 'is-done' => $done]) }}>
    @if ($cover)
        @if ($href)
            <a class="kl-kanban-card-cover" href="{{ \Celke\Kole\Url::link($href) }}" tabindex="-1" aria-hidden="true"><img src="{{ $cover }}" alt="" loading="lazy"></a>
        @else
            <div class="kl-kanban-card-cover"><img src="{{ $cover }}" alt="" loading="lazy"></div>
        @endif
    @endif
    <div @class(['kl-kanban-card-body', 'kl-kanban-card-body--tool' => $hasTools])>
        @if ($tags)
            <div class="kl-kanban-card-tags">
                @foreach ($tags as $tag)
                    <x-kole::tag :label="$tag['label']" :color="$tag['color'] ?? 'neutral'" />
                @endforeach
            </div>
        @endif
        <h4 class="kl-kanban-card-title">
            @if ($href)
                <a class="kl-kanban-card-open" href="{{ \Celke\Kole\Url::link($href) }}">{{ $title }}</a>
            @else
                {{ $title }}
            @endif
        </h4>
        @if ($description)
            <p class="kl-kanban-card-desc">{{ $description }}</p>
        @endif
        @isset($extra)
            <div class="kl-kanban-card-extra">{{ $extra }}</div>
        @endisset
        @if (! empty($subtasks['total']))
            @php $sub = __('kole::messages.kanban.subtasksDone', ['done' => $subtasks['done'] ?? 0, 'total' => $subtasks['total']]); @endphp
            <div class="kl-kanban-card-sub" title="{{ $sub }}">
                <span class="kl-kanban-card-sub-num">{!! \Celke\Kole\Icons::svg('list-checks') !!}<span aria-hidden="true">{{ $subtasks['done'] ?? 0 }}/{{ $subtasks['total'] }}</span><span class="kl-sr">{{ $sub }}</span></span>
                <x-kole::progress :value="$subtasks['done'] ?? 0" :max="$subtasks['total']" height="xs" :color="($subtasks['done'] ?? 0) >= $subtasks['total'] ? 'success' : 'primary'" :label="__('kole::messages.kanban.subtasks')" />
            </div>
        @endif
        @if ($hasFooter)
            <div class="kl-kanban-card-footer">
                @if ($priority)
                    <x-kole::priority-badge :priority="$priority" />
                @endif
                @if ($dueDate)
                    <x-kole::due-badge :due="$dueDate" :done="$done" :now="$now" />
                @endif
                @if ($attachments)
                    @php $t = trans_choice('kole::messages.kanban.attachmentCount', $attachments, ['n' => $attachments]); @endphp
                    <span class="kl-kanban-card-cont" title="{{ $t }}">{!! \Celke\Kole\Icons::svg('paperclip') !!}<span aria-hidden="true">{{ $attachments }}</span><span class="kl-sr">{{ $t }}</span></span>
                @endif
                @if ($comments)
                    @php $t = trans_choice('kole::messages.kanban.commentCount', $comments, ['n' => $comments]); @endphp
                    <span class="kl-kanban-card-cont" title="{{ $t }}">{!! \Celke\Kole\Icons::svg('message-square') !!}<span aria-hidden="true">{{ $comments }}</span><span class="kl-sr">{{ $t }}</span></span>
                @endif
                @if ($assignees)
                    <x-kole::avatar-group :people="$assignees" class="kl-kanban-card-people" size="1.5rem" />
                @endif
            </div>
        @endif
        @if ($hasTools)
            <div class="kl-kanban-card-tool">
                {{ $actions ?? '' }}
                @if ($handle)
                    <x-kole::drag-handle />
                @endif
            </div>
        @endif
    </div>
</article>
