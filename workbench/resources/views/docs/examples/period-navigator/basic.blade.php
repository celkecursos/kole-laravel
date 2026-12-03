@php
    // starts at the current month; the arrows and shortcuts come back with ?period=…&from=…&until=…
    $period = \Celke\Kole\Period::fromRequest(request());
    $sales = ['2026-09-12', '2026-10-03', '2026-10-28', '2026-11-05', '2026-11-13'];
    $inRange = count(array_filter($sales, fn ($d) => $d >= $period['from'] && $d <= $period['until']));
@endphp
<div class="demo-stack">
    <x-kole::period-navigator :value="$period" />
    <small>{{ $period['from'] }} a {{ $period['until'] }} · {{ $inRange }} de {{ count($sales) }} vendas em {{ \Celke\Kole\Period::label($period) }}</small>
</div>
