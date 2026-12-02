{{--
    Line, bar or combined chart (kole-react's LineChart / BarChart / ComboChart engine). Usually
    through <x-kole::line-chart>, <x-kole::bar-chart> or <x-kole::combo-chart>.

    <x-kole::chart title="Vendas" :data="$rows" :x-axis="['key' => 'month', 'type' => 'date', 'label' => 'Mês']"
                   :y-axis="['label' => 'Vendas', 'unit' => 'mil R$']" :series="[['key' => 'sales', 'label' => 'Vendas', 'type' => 'line']]" />

    `data`: one array per X point. `xAxis`: key, type (category · date · number), label. `yAxis` /
    `rightYAxis`: label, unit, format (currency · currencyWhole · currencyCompact · percent · integer), min, max. `series`: key, label,
    type (line · bar), color, dashed, axis (left · right). `orientation`: vertical · horizontal.
    `points`, `area`, `references` [['value', 'label', 'axis']], `bands` [['from', 'until', 'label']],
    `diverging`, `labelsOnBars`, `height` (280), `legend`, `viewData`, `animation`, `emptyText`,
    `loading` (a skeleton in place of the drawing), `rating` (a note below the chart).
    The drawing follows the container's width (resources/js/charts.js); the "view data" table is
    already in the HTML.
--}}
@props([
    'title' => '',
    'description' => null,
    'data' => [],
    'xAxis' => ['key' => 'x', 'type' => 'category'],
    'yAxis' => null,
    'rightYAxis' => null,
    'series' => [],
    'orientation' => 'vertical',
    'points' => null,
    'area' => false,
    'references' => [],
    'bands' => [],
    'diverging' => false,
    'labelsOnBars' => false,
    'height' => 280,
    'legend' => true,
    'viewData' => true,
    'animation' => false,
    'emptyText' => null,
    'loading' => false,
    'rating' => null,
])
@php
    $data = array_values(array_map(fn ($d) => (array) $d, $data instanceof \Illuminate\Support\Collection ? $data->all() : (array) $data));
    $series = array_values((array) $series);
    $hasRight = (bool) $rightYAxis;
    $sideOf = fn ($s) => ! $hasRight ? 'left' : ($s['axis'] ?? (($s['type'] ?? 'line') === 'bar' ? 'left' : 'right'));
    $axisOf = fn ($side) => $side === 'right' ? $rightYAxis : $yAxis;
    $msg = \Celke\Kole\Chart::messages();
    $legendItems = [];
    foreach ($series as $i => $s) {
        $side = $sideOf($s);
        $unit = $axisOf($side)['unit'] ?? null;
        $suffix = $hasRight ? ' ('.($unit ? $unit.', ' : '').__('kole::messages.chart.axis', ['side' => $side === 'right' ? $msg['rightAxis'] : $msg['leftAxis']]).')' : '';
        $legendItems[] = [
            'key' => $s['key'],
            'label' => $s['label'].$suffix,
            'color' => $diverging && ($s['type'] ?? 'line') === 'bar' ? 'var(--chart-pos)' : \Celke\Kole\Chart::color($i, $s['color'] ?? null),
            'shape' => ($s['type'] ?? 'line') === 'bar' ? 'bar' : 'line',
            'dashed' => ! empty($s['dashed']),
        ];
    }
    $complete = \Celke\Kole\Chart::xLabels(array_map(fn ($d) => $d[$xAxis['key']] ?? null, $data), $xAxis);
    $columns = [$xAxis['label'] ?? (($xAxis['type'] ?? 'category') === 'category' ? $msg['category'] : (($xAxis['type'] ?? '') === 'date' ? $msg['date'] : $msg['value']))];
    foreach ($series as $s) {
        $axis = $axisOf($sideOf($s));
        $columns[] = ! empty($axis['unit']) ? $s['label'].' ('.$axis['unit'].')' : $s['label'];
    }
    $config = [
        'kind' => 'cartesian',
        'title' => $title,
        'description' => $description,
        'data' => $data,
        'xAxis' => $xAxis,
        'yAxis' => $yAxis,
        'rightYAxis' => $rightYAxis,
        'series' => array_map(fn ($s) => $s + ['type' => 'line'], $series),
        'orientation' => $orientation,
        'points' => $points,
        'area' => (bool) $area,
        'references' => $references,
        'bands' => $bands,
        'diverging' => (bool) $diverging,
        'labelsOnBars' => (bool) $labelsOnBars,
        'height' => (int) $height,
        'animation' => (bool) $animation,
        'messages' => $msg,
    ];
    $empty = ! $data || ! $series;
    // loading: only the title and the skeleton
    $viewData = $viewData && ! $loading;
@endphp
<figure {{ $attributes->class(['kl-chart', 'kl-chart--animated' => $animation]) }} data-kl-chart>
    @include('kole::partials.chart-top')
    @if ($legend && count($legendItems) > 1 && ! $empty && ! $loading)
        <div class="kl-chart-legend" role="group" aria-label="{{ __('kole::messages.chart.series', ['title' => $title]) }}">
            @foreach ($legendItems as $item)
                <button type="button" class="kl-chart-legend-item" aria-pressed="true" title="{{ $msg['hideSeries'] }}" data-kl-series="{{ $item['key'] }}"
                        data-hide="{{ $msg['hideSeries'] }}" data-show="{{ $msg['showSeries'] }}">
                    {!! \Celke\Kole\Chart::swatch($item['color'], $item['shape'], $item['dashed']) !!}{{ $item['label'] }}
                </button>
            @endforeach
        </div>
    @endif
    <div class="kl-chart-area">
        @if ($loading)
            <x-kole::skeleton :height="$height.'px'" />
        @elseif ($empty)
            <x-kole::empty-state :title="$emptyText ?? $msg['empty']" icon="chart-column" />
        @else
            <div class="kl-chart-plot" role="img" aria-label="{{ $description ? $title.'. '.$description : $title }}" tabindex="0" data-kl-chart-plot {!! \Celke\Kole\Css::attr(['min-height' => $height.'px']) !!}></div>
            <div hidden data-kl-chart-table>
                <x-kole::table :label="$title" appearance="grid">
                    <x-slot:header>
                        @foreach ($columns as $k => $col)
                            <th scope="col" @if ($k > 0) class="kl-num" @endif>{{ $col }}</th>
                        @endforeach
                    </x-slot:header>
                    @foreach ($data as $i => $d)
                        <tr>
                            <td>{{ $complete[$i] }}</td>
                            @foreach ($series as $s)
                                <td class="kl-num">{{ \Celke\Kole\Chart::value($d[$s['key']] ?? null, $axisOf($sideOf($s)), false) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </x-kole::table>
            </div>
        @endif
    </div>
    @if ($rating && ! $loading && ! $empty)
        <p class="kl-chart-note">{{ $rating }}</p>
    @endif
    <div class="kl-sr" aria-live="polite" data-kl-chart-live></div>
    @unless ($empty || $loading)
        <script type="application/json" data-kl-chart-config>{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
    @endunless
</figure>
