@php
    // the series lives in the app: the base event and the rule
    $first = now()->startOfMonth();
@endphp
<div class="wb-calendar-repeat">
    <x-kole::mini-calendar for="ex-meetings" :value="now()" />
    <div class="wb-calendar-main">
        <x-kole::calendar id="ex-meetings" label="Reuniões" view="week" :series="[[
            'event' => ['id' => 'meeting', 'title' => 'Reunião de vendas', 'start' => $first->copy()->setTime(9, 0), 'end' => $first->copy()->setTime(10, 0)],
            'rule' => ['frequency' => 'weekly', 'weekdays' => [1, 4]],
        ]]" />
    </div>
</div>
