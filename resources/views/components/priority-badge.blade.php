{{-- Flag with the priority: <x-kole::priority-badge priority="high" />. `priority`: low · medium · high · critical. `compact`: just the colored flag (the name stays for screen readers and the tooltip). --}}
@props(['priority' => 'medium', 'compact' => false])
@php
    $map = ['low' => ['priorityLow', 'neutral'], 'medium' => ['priorityMedium', 'info'], 'high' => ['priorityHigh', 'warning'], 'critical' => ['priorityCritical', 'danger']];
    [$key, $severity] = $map[$priority] ?? $map['medium'];
    $name = __('kole::messages.kanban.'.$key);
    $text = __('kole::messages.kanban.priority', ['name' => mb_strtolower($name)]);
@endphp
@if ($compact)
    <span {{ $attributes->class(['kl-priority-icon']) }} data-color="{{ $severity }}" title="{{ $text }}">{!! \Celke\Kole\Icons::svg('flag') !!}<span class="kl-sr">{{ $text }}</span></span>
@else
    <span title="{{ $text }}" {{ $attributes }}>
        <x-kole::badge :color="$severity" appearance="soft" format="pill" icon="flag"><span aria-hidden="true">{{ $name }}</span><span class="kl-sr">{{ $text }}</span></x-kole::badge>
    </span>
@endif
