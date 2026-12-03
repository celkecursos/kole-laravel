{{-- kole-react demo/pages/Tables.tsx — $table: categories · payments · states · cities --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoData;

    $x = fn (string $k, array $v = []) => t('pages.tables.texts.'.$k, $v);
    // field, label, sortable, align, featured, width, format(value, row), severity(row)
    $col = fn (string $field, string $label, array $o = []) => ['field' => $field, 'label' => $label] + $o + ['sortable' => false, 'align' => null, 'featured' => false, 'width' => null, 'format' => null, 'severity' => null];
    $config = match ($table) {
        'payments' => [
            'title' => $x('paymentMethods'), 'titleKey' => 'pages.paymentMethods.title', 'icon' => 'credit-card', 'item' => $x('paymentMethod'),
            'records' => DemoData::paymentMethods(), 'describe' => fn ($r) => tc($r['name']), 'order' => 'name',
            'columns' => [
                $col('name', $x('paymentMethod2'), ['sortable' => true, 'featured' => true, 'format' => fn ($v) => tc($v)]),
                $col('type', $x('type'), ['sortable' => true, 'format' => fn ($v) => tc($v), 'severity' => fn ($r) => $r['type'] === 'À vista' ? 'success' : 'info']),
                $col('fee', $x('fee'), ['sortable' => true, 'align' => 'right', 'format' => fn ($v) => Format::number($v, 2).'%']),
                $col('due', $x('settlement'), ['sortable' => true, 'align' => 'right', 'format' => fn ($v) => $v ? $x('dayS', ['v' => $v]) : $x('instant')]),
            ],
        ],
        'states' => [
            'title' => $x('states'), 'titleKey' => 'pages.states.title', 'icon' => 'map', 'item' => 'estado',
            'records' => DemoData::states(), 'describe' => fn ($r) => $r['name'], 'order' => 'abbr',
            'columns' => [
                $col('abbr', $x('state'), ['sortable' => true, 'featured' => true, 'align' => 'center', 'width' => '5rem']),
                $col('name', $x('name'), ['sortable' => true]),
                $col('region', $x('region'), ['sortable' => true, 'format' => fn ($v) => tc($v)]),
                $col('capital', $x('capital'), ['sortable' => true]),
            ],
        ],
        'cities' => [
            'title' => $x('cities'), 'titleKey' => 'pages.cities.title', 'icon' => 'map-pin', 'item' => 'cidade',
            'records' => DemoData::cities(), 'describe' => fn ($r) => $r['name'].'/'.$r['uf'], 'order' => 'name',
            'columns' => [
                $col('name', $x('city'), ['sortable' => true, 'featured' => true]),
                $col('uf', $x('state'), ['sortable' => true, 'align' => 'center', 'width' => '5rem']),
                $col('population', $x('population'), ['sortable' => true, 'align' => 'right', 'format' => fn ($v) => Format::number($v)]),
                $col('capital', $x('capital'), ['format' => fn ($v) => $v ? $x('yes') : $x('no'), 'severity' => fn ($r) => $r['capital'] ? 'info' : 'neutral']),
            ],
        ],
        default => [
            'title' => $x('categories'), 'titleKey' => 'pages.categories.title', 'icon' => 'tags', 'item' => 'categoria',
            'records' => DemoData::categories(), 'describe' => fn ($r) => tc($r['name']), 'order' => 'name',
            'columns' => [
                $col('code', $x('code'), ['sortable' => true, 'width' => '6rem']),
                $col('name', $x('category'), ['sortable' => true, 'featured' => true, 'format' => fn ($v) => tc($v)]),
                $col('description', $x('description'), ['format' => fn ($v) => tc($v)]),
                $col('products', $x('products'), ['sortable' => true, 'align' => 'right']),
                $col('active', $x('status'), ['format' => fn ($v) => $v ? $x('active') : $x('inactive'), 'severity' => fn ($r) => $r['active'] ? 'success' : 'neutral']),
            ],
        ],
    };

    // the deleted rows of this table stay in the session ("Restore records" brings them back)
    $deleted = session('demo.tables.'.$table, []);
    $records = collect($config['records'])->reject(fn ($r) => in_array($r['id'], $deleted, true));
    $sortable = collect($config['columns'])->where('sortable', true)->pluck('field')->all();
    if (! request()->has('sort')) {
        request()->query->add(['sort' => $config['order'], 'direction' => 'asc']);
    }
    $sort = in_array(request('sort'), $sortable, true) ? request('sort') : $config['order'];
    $direction = request('direction') === 'desc' ? 'desc' : 'asc';
    // like localeCompare('pt-BR'): accents and case only break ties
    $key = fn ($v) => mb_strtolower(\Illuminate\Support\Str::ascii((string) $v));
    $sorted = $records->sort(function ($a, $b) use ($sort, $key) {
        return is_string($a[$sort]) ? (strcmp($key($a[$sort]), $key($b[$sort])) ?: strcmp($a[$sort], $b[$sort])) : $a[$sort] <=> $b[$sort];
    });
    if ($direction === 'desc') {
        $sorted = $sorted->reverse();
    }
    $sorted = $sorted->values();
    $perPage = in_array((int) request('per_page'), [5, 10, 20], true) ? (int) request('per_page') : 5;
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($sorted->forPage($page, $perPage)->values(), $sorted->count(), $perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);

    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
    $headers = function (bool $withSort) use ($config) {
        $html = '';
        foreach ($config['columns'] as $c) {
            $attrs = new \Illuminate\View\ComponentAttributeBag(array_filter(['data-kl-vars' => $c['width'] ? \Celke\Kole\Css::vars(['width' => $c['width']]) : null]));
            $html .= $withSort && $c['sortable']
                ? \Illuminate\Support\Facades\Blade::render('<x-kole::table-sort :column="$c[\'field\']" :align="$c[\'align\']" :attributes="$attrs">{{ $c[\'label\'] }}</x-kole::table-sort>', ['c' => $c, 'attrs' => $attrs])
                : '<th scope="col"'.($c['align'] ? ' class="is-'.$c['align'].'"' : '').' '.$attrs->toHtml().'>'.e($c['label']).'</th>';
        }

        return new \Illuminate\Support\HtmlString($html);
    };
    $cells = function (array $r) use ($config) {
        $html = '';
        foreach ($config['columns'] as $c) {
            $v = $r[$c['field']];
            $text = $c['format'] ? $c['format']($v, $r) : ($v === null || $v === '' ? '—' : (string) $v);
            $inner = $c['severity'] ? \Illuminate\Support\Facades\Blade::render('<x-kole::status :label="$l" :severity="$s" />', ['l' => $text, 's' => $c['severity']($r)]) : e($text);
            $class = trim(($c['align'] ? 'is-'.$c['align'] : '').($c['featured'] ? ' is-featured' : ''));
            $html .= '<td'.($class ? ' class="'.$class.'"' : '').'>'.$inner.'</td>';
        }

        return new \Illuminate\Support\HtmlString($html);
    };
    $first = $sorted->take(5);
@endphp
<x-layouts.demo :title="t($config['titleKey'])">
    <div class="demo-stack">
        <x-kole::page-header :title="t($config['titleKey'])" breadcrumb :icon="$config['icon']">
            <x-slot:actions>
                <x-kole::button :label="$x('add2')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('add3', ['item' => $config['item']])])" />
            </x-slot:actions>
        </x-kole::page-header>

        <x-block :title="t('pages.tables.sections.stripedSortingPaginationActions')">
            <x-kole::table :label="tc($config['title'])" :paginator="$paginator" :per-page="[5, 10, 20]" :empty="$sorted->isEmpty()">
                <x-slot:header>
                    {{ $headers(true) }}
                    <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
                </x-slot:header>
                @foreach ($paginator as $r)
                    <tr>
                        {{ $cells($r) }}
                        <td class="kl-table-col-actions">
                            <div class="kl-table-actions">
                                <x-kole::row-action icon="pencil" :label="$x('edit')" severity="accent" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('edit'), 'detail' => $config['describe']($r)])" />
                                <x-kole::row-action icon="trash-2" :label="$x('delete2')" severity="danger" method="delete" :href="route('demo.tables.destroy', [$table, $r['id']])"
                                                    :confirm="$x('willPermanentlyRemoved', ['value' => $config['describe']($r)])" :confirm-title="$x('delete', ['item' => $config['item']])" :confirm-label="tc('Excluir')" />
                            </div>
                        </td>
                    </tr>
                @endforeach
                <x-slot:emptyActions>
                    <form method="POST" action="{{ route('demo.tables.restore', $table) }}">@csrf<x-kole::button type="submit" :label="$x('restoreRecords')" severity="secondary" /></form>
                </x-slot:emptyActions>
            </x-kole::table>
        </x-block>

        <x-block :title="t('pages.tables.sections.gridSingleSelection')" data-wb-single-out>
                <x-kole::table appearance="grid" :label="$x('singleSelection', ['title' => $config['title']])">
                    <x-slot:header>
                        <x-kole::table-select-all single />
                        {{ $headers(false) }}
                    </x-slot:header>
                    @foreach ($first as $r)
                        <tr data-describe="{{ $config['describe']($r) }}">
                            <x-kole::table-select single :value="$r['id']" :n="$loop->iteration" />
                            {{ $cells($r) }}
                        </tr>
                    @endforeach
                </x-kole::table>
                <span>{{ $x('selected') }}<span data-wb-out>nenhum</span></span>
        </x-block>

        <x-block :title="t('pages.tables.sections.multipleSelectionClickableRow')" data-wb-count-out :data-template="$x('selected2', ['n' => '{n}'])">
                <x-kole::table :label="$x('multipleSelection', ['title' => $config['title']])">
                    <x-slot:header>
                        <x-kole::table-select-all />
                        {{ $headers(false) }}
                    </x-slot:header>
                    @foreach ($first as $r)
                        <tr>
                            <x-kole::table-select :value="$r['id']" :n="$loop->iteration" />
                            {{ $cells($r) }}
                        </tr>
                    @endforeach
                </x-kole::table>
            <span data-wb-count>{{ $x('selected2', ['n' => 0]) }}</span>
                <x-kole::table :label="$x('clickableRow', ['title' => $config['title']])" :data-wb-row-toast="$x('rowClicked')">
                    <x-slot:header>{{ $headers(false) }}</x-slot:header>
                    @foreach ($sorted->take(3) as $r)
                        <tr data-kl-row="{{ $config['describe']($r) }}">{{ $cells($r) }}</tr>
                    @endforeach
                </x-kole::table>
        </x-block>

        <x-block :title="t('pages.tables.sections.states')" data-wb-states>
                <x-kole::choice-group name="wb-table-state" :label="$x('tableState')" value="carregando" :options="[
                    ['value' => 'carregando', 'label' => $x('loading')], ['value' => 'atualizando', 'label' => $x('refreshing')],
                    ['value' => 'erro', 'label' => $x('error')], ['value' => 'vazio', 'label' => $x('empty')],
                ]" />
                @foreach (['carregando', 'atualizando', 'erro', 'vazio'] as $state)
                    <div data-wb-state="{{ $state }}" @if ($state !== 'carregando') hidden @endif>
                        <x-kole::table :label="tc($config['title']).' ('.$state.')'" :loading="$state === 'carregando'" :refreshing="$state === 'atualizando'" :error="$state === 'erro'"
                                       reloadable :empty="$state === 'vazio'" :empty-title="$x('noRecordsYet')" :empty-description="$x('addFirstRecordGet')" data-wb-reload-to="atualizando">
                            <x-slot:header>{{ $headers(false) }}</x-slot:header>
                            @foreach ($first as $r)
                                <tr>{{ $cells($r) }}</tr>
                            @endforeach
                            <x-slot:emptyActions>
                                <x-kole::button :label="$x('add')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('add')])" />
                            </x-slot:emptyActions>
                        </x-kole::table>
                    </div>
                @endforeach
        </x-block>
    </div>
</x-layouts.demo>
