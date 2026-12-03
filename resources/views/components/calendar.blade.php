{{--
    Event calendar with month, week, day and list views (kole-react's Calendar). Drawn in the
    browser (resources/js/calendar.js) from the events given here.

    <x-kole::calendar id="schedule" label="Agenda" :events="$events" view="week" editable :change-action="route('events.move')" />

    Event: id, title, start and end ("YYYY-MM-DD" or "YYYY-MM-DDTHH:mm"), allDay, color (primary,
    success, warning, danger, info, accent, chart-1…6), category, href (a click opens it), fixed.
    `series`: recurring events [['event' => [...], 'rule' => ['frequency' => 'weekly', 'weekdays' => [1, 4]]]]
    (daily · weekly · monthly · yearly; range, until, times, exceptions), expanded for the visible period.
    `view` (month · week · day · list), `views`, `date`, `weekStart` (0 Sunday · 1 Monday), `maxPerDay`,
    `startTime`/`endTime` (7–21), `editable` (drag, resize, Alt+arrows → `kl-event-change`, and POST to
    `changeAction`), `selectable` (drag over the hours → `kl-time-select`), `timeClick` (`kl-time-click`),
    `dayClick` (`kl-day-click`), `draft` (dashed provisional event). Also `kl-period` and `kl-event-click`.
    Kole.calendar.setEvents(el, events) / setSeries / setDraft / setWeekStart / goTo change it from the page.
--}}
@props([
    'events' => [],
    'series' => [],
    'view' => 'month',
    'views' => ['month', 'week', 'day', 'list'],
    'date' => null,
    'today' => null,
    'weekStart' => 0,
    'maxPerDay' => 3,
    'startTime' => 7,
    'endTime' => 21,
    'editable' => false,
    'selectable' => false,
    'timeClick' => false,
    'dayClick' => false,
    'changeAction' => null,
    'draft' => null,
    'label' => null,
    'emptyText' => null,
    'loading' => false,
    'id' => null,
])
@php
    $id ??= 'kl-cal-'.\Illuminate\Support\Str::random(6);
    $m = (array) __('kole::messages.calendar');
    $toIso = fn ($d) => $d instanceof \DateTimeInterface ? $d->format('Y-m-d\TH:i') : $d;
    $norm = fn ($e) => array_merge((array) $e, ['start' => $toIso(((array) $e)['start'] ?? null), 'end' => $toIso(((array) $e)['end'] ?? null)]);
    $config = [
        'events' => array_map($norm, $events instanceof \Illuminate\Support\Collection ? $events->all() : (array) $events),
        'series' => array_map(fn ($s) => ['event' => $norm($s['event']), 'rule' => $s['rule']], (array) $series),
        'view' => $view, 'date' => $toIso($date), 'today' => $toIso($today), 'weekStart' => (int) $weekStart, 'maxPerDay' => (int) $maxPerDay,
        'startTime' => (int) $startTime, 'endTime' => (int) $endTime, 'editable' => (bool) $editable, 'selectable' => (bool) $selectable,
        'timeClick' => (bool) $timeClick, 'dayClick' => (bool) $dayClick, 'changeAction' => $changeAction ? \Celke\Kole\Url::link($changeAction) : null,
        'draft' => $draft ? $norm($draft) : null, 'loading' => (bool) $loading, 'messages' => $m,
    ];
@endphp
<section {{ $attributes->class(['kl-calendar']) }} id="{{ $id }}" aria-label="{{ $label ?? $m['label'] }}" data-kl-calendar>
    <div class="kl-calendar-bar">
        <div class="kl-calendar-nav">
            <x-kole::button :label="__('kole::messages.common.today')" severity="secondary" appearance="outline" size="small" data-kl-cal-today />
            <x-kole::button icon="chevron-left" :aria-label="$m['previous']['month']" :tooltip="$m['previous']['month']" severity="secondary" appearance="text" size="small" data-kl-cal-prev />
            <x-kole::button icon="chevron-right" :aria-label="$m['next']['month']" :tooltip="$m['next']['month']" severity="secondary" appearance="text" size="small" data-kl-cal-next />
            <h2 class="kl-calendar-title" aria-live="polite" data-kl-cal-title></h2>
        </div>
        @if (count($views) > 1)
            <div class="kl-tabs kl-tabs--segmented kl-tabs--align-start">
                <div class="kl-tabs-bar" role="tablist" aria-label="{{ $m['view'] }}">
                    @foreach ($views as $v)
                        <button type="button" role="tab" @class(['kl-tabs-tab', 'is-on' => $v === $view]) aria-selected="{{ $v === $view ? 'true' : 'false' }}" tabindex="{{ $v === $view ? 0 : -1 }}" data-kl-cal-view="{{ $v }}"><span class="kl-tabs-label">{{ $m[$v] }}</span></button>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
    <div data-kl-cal-body>
        @if ($loading)
            <x-kole::skeleton height="32rem" />
        @endif
    </div>
    <span class="kl-sr" aria-live="polite" data-kl-cal-live></span>
    <x-kole::dialog :id="$id.'-day'" title=" " icon="calendar" size="small" data-kl-cal-dialog>
        <div class="kl-calendar-day-all" data-kl-cal-day-all></div>
    </x-kole::dialog>
    <template data-kl-cal-empty><x-kole::empty-state :title="$emptyText ?? $m['emptyMonth']" icon="calendar" /></template>
    <template data-kl-cal-icons><span data-icon="refresh-cw">{!! \Celke\Kole\Icons::svg('refresh-cw') !!}</span></template>
    <script type="application/json" data-kl-calendar-config>{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
</section>
