{{--
    kole-react demo/pages/advanced/CalendarDemo.tsx. The sales schedule is built for the month the
    person is looking at: the template below goes to the page, and workbench.js rebuilds it on
    kl-period (a real app would fetch that month from the server).
--}}
@php
    $k = fn (string $key, array $v = []) => t('pages.calendar.texts.'.$key, $v);
    $s = fn (string $key) => t('pages.calendar.sections.'.$key);
    $today = now()->startOfDay();
    // [id, title, category, color, day, hour, minute, end day, end hour, end minute, all day]
    $monthTemplate = array_map(fn ($e) => ['id' => $e[0], 'title' => tc($e[1]), 'category' => tc($e[2]), 'color' => $e[3], 'at' => $e[4], 'until' => $e[5] ?? null, 'allDay' => $e[6] ?? false], [
        [1, 'Inventário do estoque', 'Estoque', 'warning', [2], [3, 23, 59], true], [2, 'Entrega · Mercado Bom Preço', 'Entrega', 'success', [4, 9], [4, 11]],
        [3, 'Visita · Padaria Pão Dourado', 'Visita', 'chart-4', [6, 14, 30], [6, 15, 30]], [4, 'Reunião de vendas', 'Reunião', 'primary', [9, 8, 30], [9, 9, 30]],
        [5, 'Entrega · Farmácia Vida Plena', 'Entrega', 'success', [9, 10], [9, 12]], [6, 'Visita · Construtora Alicerce', 'Visita', 'chart-4', [9, 14]],
        [7, 'Ligação · Loja Casa & Cia', 'Ligação', 'info', [9, 16]], [8, 'Fechamento do caixa', 'Financeiro', 'accent', [9, 18]],
        [9, 'Promoção de Pix', 'Marketing', 'chart-2', [12], [18, 23, 59], true], [10, 'Entrega · Restaurante Sabor Caseiro', 'Entrega', 'success', [15, 9]],
        [11, 'Prazo · boletos do mês', 'Financeiro', 'danger', [20], null, true], [12, 'Treinamento da equipe', 'Reunião', 'primary', [22, 13], [22, 17]],
        [13, 'Visita · Clínica Bem-Estar', 'Visita', 'chart-4', [25, 10]], [14, 'Entrega · Distribuidora Litoral', 'Entrega', 'success', [27, 8], [27, 10]],
        [15, 'Reunião de resultados', 'Reunião', 'primary', [28, 15], [28, 16, 30]],
    ]);
    $at = fn ($base, array $p) => $base->copy()->setDay($p[0])->setTime($p[1] ?? 0, $p[2] ?? 0);
    $fmt = fn ($d, bool $allDay) => $allDay ? $d->format('Y-m-d') : $d->format('Y-m-d\TH:i');
    $monthEvents = fn ($base) => array_map(fn ($e) => ['id' => $e['id'], 'title' => $e['title'], 'category' => $e['category'], 'color' => $e['color'], 'allDay' => $e['allDay'],
        'start' => $fmt($at($base, $e['at']), $e['allDay']), 'end' => $e['until'] ? $at($base, $e['until'])->format('Y-m-d\TH:i') : null], $monthTemplate);
    $month = $monthEvents($today->copy()->startOfMonth());

    $rel = fn (int $days, int $h = 0, int $m = 0) => $today->copy()->addDays($days)->setTime($h, $m);
    $ev = fn ($id, $title, $cat, $color, $start, $end = null, $allDay = false, array $extra = []) => ['id' => $id, 'title' => tc($title), 'category' => tc($cat), 'color' => $color, 'allDay' => $allDay,
        'start' => $fmt($start, $allDay), 'end' => $end?->format('Y-m-d\TH:i')] + $extra;
    $week = [
        $ev('s1', 'Promoção de Pix', 'Marketing', 'chart-2', $rel(-1), $rel(2, 23, 59), true), $ev('s2', 'Reunião de vendas', 'Reunião', 'primary', $rel(0, 8, 30), $rel(0, 9, 30)),
        $ev('s3', 'Visita · Loja Casa & Cia', 'Visita', 'chart-4', $rel(0, 9), $rel(0, 11)), $ev('s4', 'Ligação · Clínica Bem-Estar', 'Ligação', 'info', $rel(0, 9, 15), $rel(0, 9, 45)),
        $ev('s5', 'Entrega · Mercado Bom Preço', 'Entrega', 'success', $rel(0, 14), $rel(0, 16)), $ev('s6', 'Fechamento do caixa', 'Financeiro', 'accent', $rel(0, 18), $rel(0, 18, 30)),
        $ev('s7', 'Entrega · Farmácia Vida Plena', 'Entrega', 'success', $rel(-1, 10), $rel(-1, 12)), $ev('s8', 'Treinamento da equipe', 'Reunião', 'primary', $rel(1, 13), $rel(1, 17)),
        $ev('s9', 'Visita · Padaria Pão Dourado', 'Visita', 'chart-4', $rel(1, 14), $rel(1, 15)), $ev('s10', 'Prazo · boletos', 'Financeiro', 'danger', $rel(2), null, true),
        $ev('s11', 'Café com fornecedor', 'Reunião', 'chart-6', $rel(-2, 8), $rel(-2, 9)), $ev('s12', 'Entrega · Distribuidora Litoral', 'Entrega', 'success', $rel(3, 7, 30), $rel(3, 9)),
    ];
    // the editable schedule: standalone events + series (the app keeps the rule)
    $seed = [
        'standalone' => [
            $ev('a1', 'Visita · Loja Casa & Cia', 'Visita', 'chart-4', $rel(0, 13), $rel(0, 14, 30)), $ev('a2', 'Entrega · Mercado Bom Preço', 'Entrega', 'success', $rel(1, 10), $rel(1, 12)),
            $ev('a3', 'Ligação · Clínica Bem-Estar', 'Ligação', 'info', $rel(2, 15), $rel(2, 15, 30)), $ev('a4', 'Feira do setor', 'Marketing', 'chart-2', $rel(-1), $rel(0, 23, 59), true),
            $ev('a5', 'Inventário', 'Estoque', 'warning', $rel(2, 8), $rel(2, 11), false, ['fixed' => true]),
        ],
        'series' => [
            ['base' => $ev('abertura', 'Abertura do caixa', 'Financeiro', 'accent', $rel(-30, 7, 30), $rel(-30, 8)), 'rule' => ['frequency' => 'weekly', 'weekdays' => [1, 2, 3, 4, 5]]],
            ['base' => $ev('vendas', 'Reunião de vendas', 'Reunião', 'primary', $rel(-28, 9), $rel(-28, 10)), 'rule' => ['frequency' => 'weekly', 'weekdays' => [$today->dayOfWeek]]],
            ['base' => $ev('aluguel', 'Aluguel da loja', 'Financeiro', 'danger', $today->copy()->subMonthsNoOverflow(2)->setDay(5), null, true), 'rule' => ['frequency' => 'monthly']],
        ],
    ];
    $json = fn ($v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="t('pages.calendar.title')">
    <div class="demo-stack" data-wb-calendar-page data-month-template="{{ $json($monthTemplate) }}"
         data-texts="{{ $json(['newEvent' => $k('newEvent'), 'create' => $k('createEvent', ['value' => '{value}']), 'create2' => $k('createEvent2', ['value' => '{value}', 'value2' => '{value2}']), 'day' => $k('day'), 'allDay' => tc('Dia inteiro'), 'until' => 'às', 'only' => $k('onlyOccurrence'), 'onlyDetail' => $k('changedOnlyDaySeries', ['title' => '{title}'])]) }}">
        <x-kole::page-header :title="t('pages.calendar.title')" icon="calendar" breadcrumb>{{ $k('monthWeekDayList') }}</x-kole::page-header>

        <x-block :title="$s('salesCalendar')" :description="$k('clickDayCreateEvent')">
            <div class="demo-line">
                <x-kole::button :label="$k('weekStartsMonday')" severity="secondary" appearance="outline" size="small" :pressed="false" data-wb-week-start />
            </div>
            <x-kole::calendar id="wb-cal-sales" :label="$k('salesCalendar')" :events="$month" day-click data-wb-month-events data-wb-day-toast="create" />
        </x-block>

        <x-block :title="$s('weekDay')" :description="$k('timeRange7Am')">
            <x-kole::calendar id="wb-cal-week" :label="$k('weekCalendar')" :events="$week" view="week" day-click time-click data-wb-day-toast="day" />
        </x-block>

        <x-block :title="$s('createDragRepeat')" :description="$k('clickEmptySlotDrag')">
            <div class="demo-schedule" data-wb-schedule data-wb-schedule-seed="{{ $json($seed) }}">
                <x-kole::card class="demo-schedule-side">
                    <x-kole::mini-calendar for="wb-cal-edit" :value="$today" data-wb-mini :data-skip="tc('Financeiro')" />
                </x-kole::card>
                <x-kole::calendar id="wb-cal-edit" :label="$k('editableCalendar')" view="week" editable selectable day-click />
                @include('partials.event-dialog')
            </div>
        </x-block>

        <x-block :title="$s('listView')" :description="$k('eventsMonthGroupedDay')">
            <x-kole::calendar id="wb-cal-list" :label="$k('listCalendar')" :events="$month" view="list" data-wb-month-events />
        </x-block>

        <div class="demo-columns">
            <x-block :title="$s('loading')">
                <x-kole::calendar :events="[]" loading :views="['month']" />
            </x-block>
            <x-block :title="$s('noEventsList')">
                <x-kole::calendar :events="[]" view="list" :empty-text="$k('noDeliveriesScheduledMonth')" />
            </x-block>
        </div>
    </div>

    <x-kole::dialog id="wb-event-details" title="" icon="calendar" size="small">
        <div class="demo-stack">
            <x-kole::details :label="$k('date')"><span data-wb-ev="date"></span></x-kole::details>
            <x-kole::details :label="$k('time')"><span data-wb-ev="time"></span></x-kole::details>
            <x-kole::details :label="$k('category')"><span data-wb-ev="category"></span></x-kole::details>
        </div>
    </x-kole::dialog>
</x-layouts.demo>
