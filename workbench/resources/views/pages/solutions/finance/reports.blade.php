{{-- kole-react demo/pages/solutions/finance/Reports.tsx — the groups open in the page (workbench.js); "Export CSV" downloads from the server --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $x = fn (string $k, array $v = []) => t('pages.finReports.texts.'.$k, $v);
    $space = F::space();
    $company = $space === 'business';
    $period = F::period();
    ['months' => $months, 'rows' => $rows, 'totalBase' => $totalBase, 'final' => $final, 'total' => $total] = F::report($space, $period);
    $cell = fn ($l, $v) => $l['type'] === 'percentual' ? Format::percent($v) : F::cur($v, cents: false);
    $file = ($company ? 'dre' : 'resumo-por-categoria').'-'.substr($months[0], 0, 7).'-a-'.substr(end($months), 0, 7).'.csv';
@endphp
<x-finance.layout :title="$company ? $x('pL') : t('pages.finReports.title')">
    <div class="demo-stack">
        <x-finance.header :title="$company ? $x('pL') : t('pages.finReports.title')" icon="file-spreadsheet">
            <x-slot:extras>
                <x-kole::button :label="$x('exportCsv')" icon="download" appearance="outline" severity="secondary" :href="url('/solutions/finance/reports/export')"
                                download="{{ $file }}" data-wb-info="{{ $x('spreadsheetGenerated') }}" data-wb-info-detail="{{ $file }}" data-wb-info-severity="success" />
            </x-slot:extras>
            {{ $company
                ? tc('Demonstração do resultado pelo regime de competência: cada lançamento conta no mês da sua data, pago ou não. Transferências entre contas ficam de fora.')
                : tc('Receitas e despesas de cada categoria, mês a mês. Transferências entre as suas contas ficam de fora.') }}
        </x-finance.header>

        <x-kole::card no-body-padding data-wb-fin-report>
            <template data-wb-icon="right">{!! \Celke\Kole\Icons::svg('chevron-right') !!}</template><template data-wb-icon="down">{!! \Celke\Kole\Icons::svg('chevron-down') !!}</template>
            <div class="fin-dre-bar">
                <strong>{{ $company ? tc('Demonstração do resultado') : tc('Resumo por categoria') }}</strong>
                <x-kole::button :label="$x('expandAll')" icon="chevrons-right" appearance="text" severity="secondary" size="small" data-wb-fin-all
                                data-wb-open="{{ $x('expandAll') }}" data-wb-close="{{ $x('collapseAll') }}" />
            </div>
            <div class="fin-dre-scroll" tabindex="0" role="region" aria-label="{{ $x('reportTableScrollSideways') }}">
                <table class="fin-dre">
                    <thead>
                        <tr>
                            <th scope="col">{{ $company ? tc('Conta') : tc('Categoria') }}</th>
                            @foreach ($months as $m)
                                <th scope="col">{{ F::shortMonth($m, true) }}</th>
                            @endforeach
                            <th scope="col">{{ $x('total') }}</th>
                            <th scope="col" title="{{ $x('verticalAnalysisShareFirst') }}">{{ $x('va') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $l)
                            @foreach ([$l, ...($l['children'] ?? [])] as $r)
                                @php
                                    $child = $r !== $l;
                                    $t = $total($r);
                                @endphp
                                <tr @class(['fin-dre-'.$r['type'], 'fin-dre-child' => $child]) @if ($child) data-wb-fin-child="{{ $l['id'] }}" hidden @endif>
                                    <th scope="row">
                                        @if (! empty($r['children']))
                                            <button type="button" class="fin-dre-open" aria-expanded="false" data-wb-fin-group="{{ $r['id'] }}">{!! \Celke\Kole\Icons::svg('chevron-right') !!}@if (! empty($r['sign']))<span class="fin-dre-sign">{{ $r['sign'] }}</span>@endif{{ $r['label'] }}</button>
                                        @else
                                            <span class="fin-dre-name">@if (! empty($r['sign']))<span class="fin-dre-sign">{{ $r['sign'] }}</span>@endif{{ $r['label'] }}</span>
                                        @endif
                                    </th>
                                    @foreach ($r['values'] as $v)
                                        <td @class(['is-neg' => $v < 0 && $r['type'] !== 'item'])>{{ $cell($r, $v) }}</td>
                                    @endforeach
                                    <td @class(['fin-dre-total', 'is-neg' => $t < 0 && $r['type'] !== 'item'])>{{ $cell($r, $t) }}</td>
                                    <td class="fin-dre-vertical">{{ $r['type'] === 'percentual' || ! $totalBase ? '' : Format::percent($t / $totalBase * 100) }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-kole::card>

        <x-kole::card>
            <x-kole::bar-chart :title="$company ? $x('netResultMonth') : $x('howMuchWasLeft')" diverging labels-on-bars :height="240"
                               :data="array_map(fn ($m, $i) => ['month' => substr($m, 0, 7), 'result' => $final['values'][$i]], $months, array_keys($months))"
                               :x-axis="['key' => 'month', 'type' => 'date', 'label' => $x('month')]" :y-axis="['format' => 'currencyCompact']"
                               :series="[['key' => 'result', 'label' => $final['label']]]" />
        </x-kole::card>
    </div>
</x-finance.layout>
