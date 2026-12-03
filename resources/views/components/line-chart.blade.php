{{-- Lines over time or categories: <x-kole::line-chart title="Vendas" :data="$rows" :x-axis="['key' => 'month', 'type' => 'date']" :series="[['key' => 'sales', 'label' => 'Vendas'], ['key' => 'target', 'label' => 'Meta', 'dashed' => true]]" area />. Takes every <x-kole::chart> prop. --}}
@props(['series' => [], 'xAxis' => ['key' => 'x', 'type' => 'category'], 'yAxis' => null, 'rightYAxis' => null, 'emptyText' => null, 'viewData' => true])
<x-kole::chart {{ $attributes }} :x-axis="$xAxis" :y-axis="$yAxis" :right-y-axis="$rightYAxis" :empty-text="$emptyText" :view-data="$viewData"
               :series="array_map(fn ($s) => ['type' => 'line'] + $s, $series)" />
