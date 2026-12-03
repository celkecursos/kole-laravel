{{-- Due date colored by its status (overdue, today, soon, on time): <x-kole::due-badge :due="$task->due_date" :done="$task->done" />. `soonDays` (2): days before it becomes "soon". --}}
@props(['due', 'done' => false, 'soonDays' => 2, 'now' => null])
@php
    $p = \Celke\Kole\Due::status($due, $now, (int) $soonDays);
    $colors = ['overdue' => 'danger', 'today' => 'warning', 'soon' => 'warning', 'on-time' => 'neutral'];
    $label = $done ? \Celke\Kole\Due::short($due, $now) : $p['label'];
    $description = $done ? __('kole::messages.time.done', ['date' => \Celke\Kole\Due::numeric($due)]) : $p['description'];
@endphp
<span title="{{ $description }}" {{ $attributes }}>
    <x-kole::badge :color="$done ? 'success' : $colors[$p['status']]" appearance="soft" format="pill" :icon="$done ? 'circle-check' : 'calendar'"><span aria-hidden="true">{{ $label }}</span><span class="kl-sr">{{ $description }}</span></x-kole::badge>
</span>
