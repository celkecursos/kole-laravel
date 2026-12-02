{{-- Colored tag for cards and tasks ("Design", "Urgente"…): <x-kole::tag label="Design" color="chart-4" />. `color`: neutral, primary, success, warning, danger, info, accent, chart-1…chart-6. --}}
@props(['label' => '', 'color' => 'neutral'])
<span {{ $attributes->class(['kl-tag', 'kl-kanban-color--'.($color ?: 'neutral')]) }}>
    <span class="kl-tag-dot" aria-hidden="true"></span>{{ $label }}
</span>
