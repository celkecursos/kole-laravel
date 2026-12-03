{{--
    Grid of cells colored by a sequential scale (kole-react's Heatmap).

    <x-kole::heatmap title="Pedidos por hora" :rows="$hours" :columns="$days" :values="$cells" unit="pedidos" rows-label="Hora" />

    `values`: [['row' => …, 'column' => …, 'value' => number|null]]. `min` / `max` (default: the data's).
    `format` (currency · percent · integer), `unit`, `scaleLegend` (the color bar), `rowsLabel`.
--}}
@props([
    'title' => '',
    'description' => null,
    'rows' => [],
    'columns' => [],
    'values' => [],
    'min' => null,
    'max' => null,
    'format' => null,
    'unit' => null,
    'scaleLegend' => true,
    'rowsLabel' => null,
    'height' => 280,
    'viewData' => true,
    'animation' => false,
    'emptyText' => null,
])
@php
    $msg = \Celke\Kole\Chart::messages();
    $map = [];
    foreach ($values as $v) {
        $map[$v['row']."\0".$v['column']] = $v['value'] ?? null;
    }
    $numbers = array_values(array_filter($map, fn ($v) => is_int($v) || is_float($v)));
    $min ??= $numbers ? min($numbers) : 0;
    $max ??= $numbers ? max($numbers) : 1;
    $axis = ['format' => $format, 'unit' => $unit];
    $step = fn ($v) => $max == $min ? 5 : min(5, max(1, (int) floor(($v - $min) / ($max - $min) * 5) + 1));
    $hasGap = false;
    $labelsWidth = ($rows ? max(array_map(fn ($l) => mb_strlen((string) $l) * 12 * 0.56, $rows)) : 0) + 8;
    $empty = ! $rows || ! $columns;
@endphp
<figure {{ $attributes->class(['kl-chart', 'kl-chart--animated' => $animation]) }} data-kl-chart data-kl-heatmap>
    @include('kole::partials.chart-top', ['empty' => $empty])
    <div class="kl-chart-area">
        @if ($empty)
            <x-kole::empty-state :title="$emptyText ?? $msg['empty']" icon="chart-column" />
        @else
            <div class="kl-chart-map" data-kl-chart-plot>
                <div class="kl-chart-map-scroll" role="img" aria-label="{{ $description ? $title.'. '.$description : $title }}" tabindex="0"
                     {!! \Celke\Kole\Css::attr(['--mapa-colunas' => count($columns), 'max-height' => $height.'px']) !!}>
                    <div class="kl-chart-map-grid" aria-hidden="true">
                        <div class="kl-chart-map-corner"></div>
                        @foreach ($columns as $j => $c)
                            <div class="kl-chart-map-col" data-kl-map-col="{{ $j }}">{{ $c }}</div>
                        @endforeach
                        @foreach ($rows as $i => $l)
                            <div class="kl-chart-map-row">
                                <div class="kl-chart-map-label">{{ $l }}</div>
                                @foreach ($columns as $j => $c)
                                    @php
                                        $v = $map[$l."\0".$c] ?? null;
                                        $none = ! is_int($v) && ! is_float($v);
                                        $hasGap = $hasGap || $none;
                                    @endphp
                                    <div @class(['kl-chart-map-cell', 'is-no-data' => $none]) @unless ($none) data-step="{{ $step($v) }}" @endunless
                                         data-kl-map-cell="{{ $l }} · {{ $c }}: {{ \Celke\Kole\Chart::value($none ? null : $v, $axis) }}" data-i="{{ $i }}" data-j="{{ $j }}"></div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="kl-chart-map-footer">
                    <span class="kl-chart-map-detail" aria-live="polite" data-kl-map-detail></span>
                    @if ($scaleLegend)
                        <span class="kl-chart-map-scale">
                            <span>{{ \Celke\Kole\Chart::value($min, $axis) }}</span>
                            <span class="kl-chart-map-colors" aria-hidden="true">
                                @for ($k = 1; $k <= 5; $k++)
                                    <span data-step="{{ $k }}"></span>
                                @endfor
                            </span>
                            <span>{{ \Celke\Kole\Chart::value($max, $axis) }}</span>
                            @if ($hasGap)
                                <span class="kl-chart-map-error"><span class="kl-chart-map-cell is-no-data" aria-hidden="true"></span>{{ $msg['noValue'] }}</span>
                            @endif
                        </span>
                    @endif
                </div>
            </div>
            <div hidden data-kl-chart-table>
                <x-kole::table :label="$title" appearance="grid">
                    <x-slot:header>
                        <th scope="col">{{ $rowsLabel ?? $msg['row'] }}</th>
                        @foreach ($columns as $c)
                            <th scope="col" class="kl-num">{{ $c }}</th>
                        @endforeach
                    </x-slot:header>
                    @foreach ($rows as $l)
                        <tr>
                            <td>{{ $l }}</td>
                            @foreach ($columns as $c)
                                @php $v = $map[$l."\0".$c] ?? null; @endphp
                                <td class="kl-num">{{ \Celke\Kole\Chart::value(is_int($v) || is_float($v) ? $v : null, ['format' => $format]) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </x-kole::table>
            </div>
        @endif
    </div>
</figure>
