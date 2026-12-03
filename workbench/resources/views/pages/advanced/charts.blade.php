{{-- kole-react demo/pages/advanced/Charts.tsx — the data comes from Workbench\App\Docs\DemoCharts (same seed, same numbers) --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoCharts;
    use Workbench\App\Docs\DemoData;

    $c = fn (string $k, array $v = []) => t('pages.charts.texts.'.$k, $v);
    $s = fn (string $k) => t('pages.charts.sections.'.$k);
    $monthly = DemoCharts::monthly();
    $last = $monthly[23];
    $previous = $monthly[22];
    $change = fn ($a, $b) => round(($a - $b) / $b * 100, 2);
    $average = DemoCharts::monthlyAverage();
    $ranking = DemoCharts::ranking();
    $rankingAverage = (int) floor(array_sum(array_column($ranking, 'total')) / count($ranking) + 0.5);
    $scatter = array_map(fn ($d) => ['product' => tc($d['product'])] + $d, DemoCharts::scatter());
    $priceTrend = DemoCharts::regression(array_map(fn ($d) => ['x' => $d['price'], 'y' => $d['units']], $scatter));
    $days = array_map('tc', ['seg', 'ter', 'qua', 'qui', 'sex', 'sáb', 'dom']);
    $heat = array_map(fn ($cell) => ['column' => tc($cell['column'])] + $cell, DemoCharts::heat());
    $hours = array_map(fn ($h) => sprintf('%02dh', $h), range(0, 23));
    $last12 = fn (string $k) => array_column(array_slice($monthly, -12), $k);
    $month = ['key' => 'month', 'type' => 'date', 'label' => $c('month')];
    $reais = ['format' => 'currencyWhole'];
    $pix = 'Pix';
    $credit = 'Cartão de crédito à vista';
    $boleto = 'Boleto bancário';
    $revenueChart = fn (bool $animated, bool $withBands) => [
        'title' => $c('monthlyRevenue'), 'data' => DemoCharts::revenue(), 'xAxis' => $month, 'yAxis' => ['label' => $c('revenue')] + $reais,
        'series' => [['key' => 'revenue', 'label' => $c('revenue')], ['key' => 'goal', 'label' => $c('target'), 'dashed' => true]],
        'references' => [['value' => $average, 'label' => $c('monthlyAverage', ['value' => Format::currency($average, cents: false)])]],
        'bands' => $withBands ? [['from' => '2024-11', 'until' => '2024-12', 'label' => $c('yearEnd')], ['from' => '2025-11', 'until' => '2025-12', 'label' => $c('yearEnd')]] : [],
        'animation' => $animated,
    ];
    $combo = [
        'title' => $c('ordersAverageTicket'), 'data' => DemoCharts::combo(), 'xAxis' => $month, 'yAxis' => ['label' => $c('orders')],
        'rightYAxis' => ['label' => $c('averageTicket'), 'format' => 'currency'], 'bars' => [['key' => 'orders', 'label' => $c('orders')]],
        'rows' => [['key' => 'ticket', 'label' => $c('averageTicket'), 'color' => 'var(--chart-2)']],
    ];
    $deviation = [
        'title' => $c('revenueAboveBelowTarget'), 'data' => DemoCharts::goalDeviation(), 'xAxis' => $month, 'yAxis' => ['label' => $c('difference'), 'unit' => tc('mil R$')],
        'series' => [['key' => 'deviation', 'label' => $c('differenceTarget')]],
    ];
    $top = [
        'title' => $c('topCustomers'), 'data' => $ranking, 'xAxis' => ['key' => 'customer', 'type' => 'category', 'label' => $c('customer')],
        'yAxis' => ['label' => $c('totalOrders')] + $reais, 'series' => [['key' => 'total', 'label' => $c('totalOrders')]],
        'references' => [['value' => $rankingAverage, 'label' => $c('average')]],
    ];
    $scatterProps = [
        'title' => $c('priceUnitsSold'), 'data' => $scatter, 'xAxis' => ['label' => $c('price'), 'format' => 'currency'], 'yAxis' => ['label' => $c('unitsSold')],
        'xKey' => 'price', 'yKey' => 'units', 'labelKey' => 'product', 'accentKey' => 'promo', 'pointsLabel' => tc('Produtos'), 'accentLabel' => $c('sale'),
    ];
@endphp
<x-layouts.demo :title="t('pages.charts.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.charts.title')" icon="chart-line" breadcrumb>{{ $c('lineBarsCombinedScatter') }}</x-kole::page-header>

        <x-kole::stat-group>
            <x-kole::stat :label="$c('juneRevenue')" :value="Format::currency($last['revenue'], cents: false)" icon="wallet" color="var(--chart-1)"
                          :change="$change($last['revenue'], $previous['revenue'])" :trend="$last12('revenue')" :description="$c('last12Months')" />
            <x-kole::stat :label="$c('ordersJune')" :value="$last['orders']" icon="shopping-cart" color="var(--chart-3)"
                          :change="$change($last['orders'], $previous['orders'])" :trend="$last12('orders')" :description="$c('last12Months')" />
            <x-kole::stat :label="$c('averageTicket')" :value="Format::currency($last['ticket'])" icon="credit-card" color="var(--chart-4)" :trend="$last12('ticket')" :description="$c('perOrder')" />
            <x-kole::stat :label="$c('noSparkline')" :value="count(DemoData::categories())" icon="tags" :description="$c('categoriesRegistered')" />
        </x-kole::stat-group>

        <x-block :title="$s('line')" :description="$c('shadedBandsYearEnd')">
            <x-kole::line-chart :description="$c('revenueJuly2024June')" area
                                :title="$revenueChart(false, true)['title']" :data="$revenueChart(false, true)['data']" :x-axis="$month" :y-axis="$revenueChart(false, true)['yAxis']"
                                :series="$revenueChart(false, true)['series']" :references="$revenueChart(false, true)['references']" :bands="$revenueChart(false, true)['bands']" />
        </x-block>

        <div class="demo-columns">
            <x-block :title="$s('severalSeriesTrend')">
                <x-kole::line-chart :title="$c('ordersPaymentMethod')" :description="$c('ordersPerMonthPaid', ['PIX' => tc($pix), 'CREDIT' => tc($credit), 'BOLETO' => tc($boleto), 'PIX2' => tc($pix)])"
                                    :data="DemoCharts::perPayment()" :x-axis="$month" :y-axis="['label' => $c('orders')]"
                                    :series="[['key' => 'pix', 'label' => tc($pix)], ['key' => 'credit', 'label' => tc($credit)], ['key' => 'boleto', 'label' => tc($boleto)],
                                              ['key' => 'trend', 'label' => $c('trend', ['PIX' => tc($pix)]), 'dashed' => true, 'color' => 'var(--chart-text)']]" />
            </x-block>
            <x-block :title="$s('manyPoints')">
                <x-kole::line-chart :title="$c('ordersPerDayJanuary')" :description="$c('n120DaysOrdersDips')" :data="DemoCharts::perDay()"
                                    :x-axis="['key' => 'day', 'type' => 'date', 'label' => $c('day')]" :y-axis="['label' => $c('orders')]"
                                    :series="[['key' => 'orders', 'label' => $c('ordersDay')]]" area />
            </x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="$s('groupedBars')">
                <x-kole::bar-chart :title="$c('salesCategoryFirstHalf')" :description="$c('salesSixActiveCategories')" :data="array_map(fn ($d) => ['category' => tc($d['category'])] + $d, DemoCharts::perCategory())"
                                   :x-axis="['key' => 'category', 'type' => 'category', 'label' => $c('category')]" :y-axis="['label' => $c('sales'), 'unit' => tc('mil R$')]"
                                   :series="[['key' => 'year2025', 'label' => '2025'], ['key' => 'year2026', 'label' => '2026']]" labels-on-bars />
            </x-block>
            <x-block :title="$s('divergingBars')">
                <x-kole::bar-chart :title="$deviation['title']" :description="$c('differenceBetweenRevenueTarget')" :data="$deviation['data']" :x-axis="$month"
                                   :y-axis="$deviation['yAxis']" :series="$deviation['series']" diverging />
            </x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="$s('horizontalBarsRanking')">
                <x-kole::bar-chart :title="$top['title']" :description="$c('sevenCustomersHighestValue')" :data="$top['data']" :x-axis="$top['xAxis']" :y-axis="$top['yAxis']"
                                   :series="$top['series']" orientation="horizontal" labels-on-bars :references="$top['references']" />
            </x-block>
            <x-block :title="$s('combinedTwoAxes')">
                <x-kole::combo-chart :title="$combo['title']" :description="$c('numberOrdersBarsLeft')" :data="$combo['data']" :x-axis="$month" :y-axis="$combo['yAxis']"
                                     :right-y-axis="$combo['rightYAxis']" :bars="$combo['bars']" :rows="$combo['rows']" />
            </x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="$s('scatterRegression')">
                <x-kole::scatter-chart :title="$scatterProps['title']" :description="$c('onePointPerProduct')" :data="$scatterProps['data']" :x-axis="$scatterProps['xAxis']"
                                       :y-axis="$scatterProps['yAxis']" x-key="price" y-key="units" label-key="product" accent-key="promo" :points-label="tc('Produtos')"
                                       :accent-label="$c('sale')" regression :rating="$c('everyR100', ['n' => abs((int) floor($priceTrend['slope'] + 0.5))])" />
            </x-block>
            <x-block :title="$s('states')">
                <div class="demo-stack">
                    <x-kole::line-chart :title="$c('loading')" :data="[]" :series="[['key' => 'y', 'label' => 'Y']]" loading :height="120" />
                    <x-kole::bar-chart :title="$c('ordersCancelledPeriod')" :data="[]" :series="[['key' => 'y', 'label' => 'Y']]" :empty-text="$c('noOrdersCancelledChosen')" />
                </div>
            </x-block>
        </div>

        <x-block :title="$s('animation')" :description="rich('pages.charts.texts.animationLinesDrawThemselves')" data-wb-replay>
            <div class="demo-line">
                <x-kole::button :label="$c('replayAnimation')" icon="rotate-cw" severity="secondary" size="small" data-wb-replay-button />
            </div>
            <div class="demo-stack" data-wb-replay-area>
                <x-kole::stat-group>
                    <x-kole::stat :label="$c('juneRevenue')" :value="Format::currency($last['revenue'], cents: false)" icon="wallet" color="var(--chart-1)" :trend="$last12('revenue')" animation :description="$c('last12Months')" />
                    <x-kole::stat :label="$c('ordersJune')" :value="$last['orders']" icon="shopping-cart" color="var(--chart-3)" :trend="$last12('orders')" animation :description="$c('last12Months')" />
                </x-kole::stat-group>
                <div class="demo-columns">
                    <x-kole::combo-chart :title="$combo['title']" :data="$combo['data']" :x-axis="$month" :y-axis="$combo['yAxis']" :right-y-axis="$combo['rightYAxis']" :bars="$combo['bars']" :rows="$combo['rows']" animation />
                    <x-kole::bar-chart :title="$deviation['title']" :data="$deviation['data']" :x-axis="$month" :y-axis="$deviation['yAxis']" :series="$deviation['series']" diverging animation />
                    <x-kole::bar-chart :title="$top['title']" :data="$top['data']" :x-axis="$top['xAxis']" :y-axis="$top['yAxis']" :series="$top['series']" orientation="horizontal" labels-on-bars :references="$top['references']" animation />
                    <x-kole::scatter-chart :title="$scatterProps['title']" :data="$scatterProps['data']" :x-axis="$scatterProps['xAxis']" :y-axis="$scatterProps['yAxis']" x-key="price" y-key="units"
                                           label-key="product" accent-key="promo" :points-label="tc('Produtos')" :accent-label="$c('sale')" regression animation />
                </div>
                <x-kole::line-chart :title="$c('monthlyRevenue')" :data="DemoCharts::revenue()" :x-axis="$month" :y-axis="$revenueChart(true, false)['yAxis']"
                                    :series="$revenueChart(true, false)['series']" area :references="$revenueChart(true, false)['references']" animation />
            </div>
        </x-block>

        <x-block :title="$s('heatMap')" :description="$c('ordersHourDayWeek')">
            <x-kole::heatmap :title="$c('ordersHourDayWeek2')" :description="$c('gridHoursDayWeek')" :rows="$hours" :columns="$days" :values="$heat"
                             :unit="tc('pedidos')" :rows-label="tc('Hora')" :height="360" animation />
        </x-block>
    </div>
</x-layouts.demo>
