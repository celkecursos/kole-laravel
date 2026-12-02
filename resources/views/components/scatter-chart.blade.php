{{--
    Two measures crossed, one point per item, with an optional regression line (kole-react's ScatterChart).

    <x-kole::scatter-chart title="Preço × unidades" :data="$products" x-key="price" y-key="units" label-key="name"
                           :x-axis="['label' => 'Preço', 'format' => 'currency']" :y-axis="['label' => 'Unidades']"
                           accent-key="on_sale" regression />

    `xKey` / `yKey`: the numeric fields. `labelKey`: the title of the details box. `accentKey`: boolean
    field, highlighted points (--chart-2). `regression`: least-squares line with r, r² and n in the
    corner. `rating`: a note below the chart. `pointsLabel`, `accentLabel`, `regressionLabel`: legend.
    Same frame props as <x-kole::chart> (height, legend, viewData, animation, emptyText, loading).
--}}
@props([
    'title' => '',
    'description' => null,
    'data' => [],
    'xAxis' => null,
    'yAxis' => null,
    'xKey' => 'x',
    'yKey' => 'y',
    'labelKey' => null,
    'accentKey' => null,
    'regression' => false,
    'rating' => null,
    'pointsLabel' => null,
    'accentLabel' => null,
    'regressionLabel' => null,
    'height' => 280,
    'legend' => true,
    'viewData' => true,
    'animation' => false,
    'emptyText' => null,
    'loading' => false,
])
@php
    $data = array_values(array_map(fn ($d) => (array) $d, $data instanceof \Illuminate\Support\Collection ? $data->all() : (array) $data));
    $msg = \Celke\Kole\Chart::messages();
    $legendItems = array_values(array_filter([
        ['key' => 'pontos', 'label' => $pointsLabel ?? $msg['points'], 'color' => 'var(--chart-1)', 'shape' => 'point'],
        $accentKey ? ['key' => 'destaque', 'label' => $accentLabel ?? $msg['highlight'], 'color' => 'var(--chart-2)', 'shape' => 'point'] : null,
        $regression ? ['key' => 'regressao', 'label' => $regressionLabel ?? $msg['trend'], 'color' => 'var(--chart-text)', 'shape' => 'line', 'dashed' => true] : null,
    ]));
    $axisTitle = fn ($axis, $fallback) => $axis ? (! empty($axis['label']) && ! empty($axis['unit']) ? $axis['label'].' ('.$axis['unit'].')' : ($axis['label'] ?? $axis['unit'] ?? $fallback)) : $fallback;
    $empty = ! $data;
    $viewData = $viewData && ! $loading;
    $config = [
        'kind' => 'scatter',
        'title' => $title,
        'description' => $description,
        'data' => $data,
        'xAxis' => $xAxis,
        'yAxis' => $yAxis,
        'xKey' => $xKey,
        'yKey' => $yKey,
        'labelKey' => $labelKey,
        'accentKey' => $accentKey,
        'regression' => (bool) $regression,
        // the legend toggles these (never the last visible one)
        'series' => array_map(fn ($i) => ['key' => $i['key']], $legendItems),
        'height' => (int) $height,
        'animation' => (bool) $animation,
        'messages' => $msg,
    ];
@endphp
<figure {{ $attributes->class(['kl-chart', 'kl-chart--animated' => $animation]) }} data-kl-chart>
    @include('kole::partials.chart-top')
    @if ($legend && count($legendItems) > 1 && ! $empty && ! $loading)
        <div class="kl-chart-legend" role="group" aria-label="{{ __('kole::messages.chart.series', ['title' => $title]) }}">
            @foreach ($legendItems as $item)
                <button type="button" class="kl-chart-legend-item" aria-pressed="true" title="{{ $msg['hideSeries'] }}" data-kl-series="{{ $item['key'] }}"
                        data-hide="{{ $msg['hideSeries'] }}" data-show="{{ $msg['showSeries'] }}">
                    {!! \Celke\Kole\Chart::swatch($item['color'], $item['shape'], ! empty($item['dashed'])) !!}{{ $item['label'] }}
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
                        @if ($labelKey)<th scope="col">{{ $msg['point'] }}</th>@endif
                        <th scope="col" class="kl-num">{{ $axisTitle($xAxis, $xKey) }}</th>
                        <th scope="col" class="kl-num">{{ $axisTitle($yAxis, $yKey) }}</th>
                        @if ($accentKey)<th scope="col">{{ $accentLabel ?? $msg['highlight'] }}</th>@endif
                    </x-slot:header>
                    @foreach ($data as $d)
                        <tr>
                            @if ($labelKey)<td>{{ $d[$labelKey] ?? '' }}</td>@endif
                            <td class="kl-num">{{ \Celke\Kole\Chart::value($d[$xKey] ?? null, array_diff_key((array) $xAxis, ['unit' => 1]), false) }}</td>
                            <td class="kl-num">{{ \Celke\Kole\Chart::value($d[$yKey] ?? null, array_diff_key((array) $yAxis, ['unit' => 1]), false) }}</td>
                            @if ($accentKey)<td>{{ ! empty($d[$accentKey]) ? __('kole::messages.common.yes') : __('kole::messages.common.no') }}</td>@endif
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
