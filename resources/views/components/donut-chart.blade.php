{{--
    Share of each part in a whole (kole-react's DonutChart).

    <x-kole::donut-chart title="Despesas por categoria" :data="$expenses" label-key="category" value-key="value" format="currency" :max-slices="6" selectable />

    `format`: currency · percent · integer (default: number). `center`: ['label' => …, 'value' => …].
    `maxSlices`: the smallest become "Others". `thickness` (0.32), `legendPosition`: side · below.
    `selectable`: clicking a slice (or Enter) fires `kl-slice` with the item in event.detail.
--}}
@props([
    'title' => '',
    'description' => null,
    'data' => [],
    'labelKey' => 'label',
    'valueKey' => 'value',
    'colorKey' => null,
    'format' => null,
    'center' => null,
    'maxSlices' => null,
    'othersLabel' => null,
    'thickness' => 0.32,
    'legendPosition' => 'side',
    'selectable' => false,
    'height' => 240,
    'legend' => true,
    'viewData' => true,
    'animation' => false,
    'emptyText' => null,
])
@php
    $data = array_values(array_map(fn ($d) => (array) $d, $data instanceof \Illuminate\Support\Collection ? $data->all() : (array) $data));
    $msg = \Celke\Kole\Chart::messages();
    $all = [];
    foreach ($data as $index => $d) {
        $v = $d[$valueKey] ?? null;
        if ((! is_int($v) && ! is_float($v)) || $v <= 0) {
            continue;
        }
        $all[] = ['key' => 'f'.$index, 'label' => (string) ($d[$labelKey] ?? ''), 'value' => $v, 'color' => $colorKey && is_string($d[$colorKey] ?? null) ? $d[$colorKey] : \Celke\Kole\Chart::color($index), 'index' => $index];
    }
    $slices = $all;
    if ($maxSlices && count($all) > $maxSlices) {
        $sorted = $all;
        usort($sorted, fn ($a, $b) => $b['value'] <=> $a['value']);
        $kept = array_slice($sorted, 0, max(1, $maxSlices - 1));
        $keys = array_column($kept, 'key');
        $rest = array_slice($sorted, count($kept));
        $slices = array_values(array_filter($all, fn ($f) => in_array($f['key'], $keys, true)));
        $slices[] = ['key' => 'outros', 'label' => $othersLabel ?? $msg['others'], 'value' => array_sum(array_column($rest, 'value')), 'color' => 'var(--chart-text)', 'index' => -1];
    }
    $total = array_sum(array_column($slices, 'value'));
    $fmt = fn ($v) => \Celke\Kole\Chart::value($v, ['format' => $format]);
    $pct = fn ($v) => \Celke\Kole\Format::number($total ? $v / $total * 100 : 0, 1).'%';
    $config = [
        'kind' => 'donut', 'title' => $title, 'description' => $description, 'data' => $data, 'slices' => $slices, 'format' => $format,
        'center' => $center, 'thickness' => (float) $thickness, 'legendPosition' => $legendPosition, 'legend' => (bool) $legend,
        'selectable' => (bool) $selectable, 'height' => (int) $height, 'messages' => $msg,
    ];
    $label = fn ($k, $default) => $k === $default ? $msg[$default === 'label' ? 'item' : 'value'] : \Illuminate\Support\Str::ucfirst($k);
@endphp
<figure {{ $attributes->class(['kl-chart', 'kl-chart--animated' => $animation]) }} data-kl-chart>
    @include('kole::partials.chart-top', ['empty' => ! $slices])
    <div class="kl-chart-area">
        @if (! $slices)
            <x-kole::empty-state :title="$emptyText ?? $msg['empty']" icon="chart-column" />
        @else
            <div data-kl-chart-plot>
                <div class="kl-donut kl-donut--side">
                    <div class="kl-chart-plot kl-donut-plot" role="img" aria-label="{{ $title }}" tabindex="0">
                        <div class="kl-donut-center" aria-hidden="true">
                            <span class="kl-donut-center-label">{{ $center['label'] ?? $msg['total'] }}</span>
                            <span class="kl-donut-center-value">{{ $center['value'] ?? $fmt($total) }}</span>
                            <span class="kl-donut-center-part" hidden></span>
                        </div>
                    </div>
                    @if ($legend)
                        <ul class="kl-donut-legend" aria-label="{{ __('kole::messages.chart.slices', ['title' => $title]) }}">
                            @foreach ($slices as $s)
                                <li>
                                    <button type="button" class="kl-donut-legend-item" aria-pressed="true" title="{{ $msg['hideSlice'] }}" data-kl-slice="{{ $s['key'] }}"
                                            data-hide="{{ $msg['hideSlice'] }}" data-show="{{ $msg['showSlice'] }}">
                                        {!! \Celke\Kole\Chart::swatch($s['color'], 'point') !!}
                                        <span class="kl-donut-legend-label">{{ $s['label'] }}</span>
                                        <span class="kl-donut-legend-value">{{ $fmt($s['value']) }}</span>
                                        <span class="kl-donut-legend-part">{{ $pct($s['value']) }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
            <div hidden data-kl-chart-table>
                <x-kole::table :label="$title" appearance="grid">
                    <x-slot:header>
                        <th scope="col">{{ $label($labelKey, 'label') }}</th>
                        <th scope="col" class="kl-num">{{ $label($valueKey, 'value') }}</th>
                        <th scope="col" class="kl-num">{{ $msg['share'] }}</th>
                    </x-slot:header>
                    @foreach ($slices as $s)
                        <tr><td>{{ $s['label'] }}</td><td class="kl-num">{{ $fmt($s['value']) }}</td><td class="kl-num">{{ $pct($s['value']) }}</td></tr>
                    @endforeach
                </x-kole::table>
            </div>
        @endif
    </div>
    <div class="kl-sr" aria-live="polite" data-kl-chart-live></div>
    @if ($slices)
        <script type="application/json" data-kl-chart-config>{!! json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
</figure>
