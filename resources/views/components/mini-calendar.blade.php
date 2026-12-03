{{--
    Small one-month calendar for a schedule's side column (kole-react's MiniCalendar): picks the
    day (arrows, Home/End, Page Up/Down and Enter too) and marks the days with events.

    <x-kole::mini-calendar for="schedule" check-events />

    `for`: id of an <x-kole::calendar>: picking a day takes it there, and its visible week is
    highlighted. `checkEvents`: dots on the linked calendar's days with events; or `checked`: the
    days with dots. `value`, `weekStart`. Fires `kl-mini-select` {date} and `kl-mini-month` {month}.
--}}
@props(['for' => null, 'value' => null, 'checked' => [], 'checkEvents' => false, 'weekStart' => 0, 'today' => null, 'label' => null])
@php
    $m = (array) __('kole::messages.calendar');
    $d = fn ($x) => $x instanceof \DateTimeInterface ? $x->format('Y-m-d') : $x;
    $config = ['for' => $for, 'value' => $d($value), 'checked' => array_map($d, (array) $checked), 'checkEvents' => (bool) $checkEvents, 'weekStart' => (int) $weekStart, 'today' => $d($today), 'messages' => $m];
@endphp
<div {{ $attributes->class(['kl-minical']) }} role="group" aria-label="{{ $label ?? $m['chooseDay'] }}" data-kl-mini-calendar>
    <div class="kl-minical-top">
        <span class="kl-minical-title" aria-live="polite" data-kl-mini-title></span>
        <x-kole::button icon="chevron-left" :aria-label="$m['previous']['month']" :tooltip="$m['previous']['month']" severity="secondary" appearance="text" size="small" data-kl-mini-step="-1" />
        <x-kole::button icon="chevron-right" :aria-label="$m['next']['month']" :tooltip="$m['next']['month']" severity="secondary" appearance="text" size="small" data-kl-mini-step="1" />
    </div>
    <div data-kl-mini-grid></div>
    <script type="application/json" data-kl-mini-config>{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
</div>
