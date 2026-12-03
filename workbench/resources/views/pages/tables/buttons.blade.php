{{-- kole-react demo/pages/ButtonsTable.tsx: BUTTONS (text + icon) in the actions instead of icons only --}}
@php
    use Workbench\App\Docs\DemoData;

    $b = fn (string $k, array $v = []) => t('pages.buttonsTable.texts.'.$k, $v);
    $deleted = session('demo.tables.buttons', []);
    $records = collect(DemoData::categories())->reject(fn ($r) => in_array($r['id'], $deleted, true));
    if (! request()->has('sort')) {
        request()->query->add(['sort' => 'name', 'direction' => 'asc']);
    }
    $sort = in_array(request('sort'), ['code', 'name', 'products'], true) ? request('sort') : 'name';
    $key = fn ($v) => mb_strtolower(\Illuminate\Support\Str::ascii((string) $v));
    $sorted = $records->sort(fn ($a, $c) => is_string($a[$sort]) ? strcmp($key($a[$sort]), $key($c[$sort])) : $a[$sort] <=> $c[$sort]);
    $sorted = (request('direction') === 'desc' ? $sorted->reverse() : $sorted)->values();
    $perPage = in_array((int) request('per_page'), [5, 10, 20], true) ? (int) request('per_page') : 5;
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($sorted->forPage($page, $perPage)->values(), $sorted->count(), $perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="t('pages.buttonsTable.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.buttonsTable.title')" icon="table" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$b('newCategory')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $b('newCategory')])" />
            </x-slot:actions>
        </x-kole::page-header>

        <x-kole::table :label="$b('categories')" :paginator="$paginator" :per-page="[5, 10, 20]" :empty="$sorted->isEmpty()" :empty-title="$b('noCategories')">
            <x-slot:header>
                <x-kole::table-sort column="code" :attributes="new \Illuminate\View\ComponentAttributeBag(['data-kl-vars' => \Celke\Kole\Css::vars(['width' => '6rem'])])">{{ $b('code') }}</x-kole::table-sort>
                <x-kole::table-sort column="name">{{ $b('category') }}</x-kole::table-sort>
                <th scope="col">{{ $b('description') }}</th>
                <x-kole::table-sort column="products" align="right">{{ $b('products') }}</x-kole::table-sort>
                <th scope="col">{{ $b('status') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach ($paginator as $c)
                <tr>
                    <td>{{ $c['code'] }}</td>
                    <td class="is-featured">{{ tc($c['name']) }}</td>
                    <td>{{ tc($c['description']) }}</td>
                    <td class="is-right">{{ $c['products'] }}</td>
                    <td><x-kole::status :label="$c['active'] ? tc('Ativa') : tc('Inativa')" :severity="$c['active'] ? 'success' : 'neutral'" /></td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::button :label="$b('view')" icon="eye" appearance="soft" size="small" format="rectangle" :data-kl-open="'wb-category-'.$c['id']" />
                            <x-kole::button :label="$b('edit')" icon="pencil" severity="accent" appearance="soft" size="small" format="rectangle"
                                            :data-kl-toast="$json(['severity' => 'info', 'title' => $b('edit'), 'detail' => tc($c['name'])])" />
                            <form class="kl-form-inline" method="POST" action="{{ route('demo.tables.destroy', ['buttons', $c['id']]) }}"
                                  data-kl-confirm="{{ $b('willPermanentlyDeleted', ['name' => $c['name']]) }}" data-kl-confirm-title="{{ $b('deleteCategory') }}"
                                  data-kl-confirm-label="{{ tc('Apagar') }}" data-kl-confirm-severity="danger">
                                @csrf
                                @method('DELETE')
                                <x-kole::button type="submit" :label="$b('delete')" icon="trash-2" severity="danger" appearance="soft" size="small" format="rectangle" />
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            <x-slot:emptyActions>
                <form method="POST" action="{{ route('demo.tables.restore', 'buttons') }}">@csrf<x-kole::button type="submit" :label="$b('restoreCategories')" severity="secondary" /></form>
            </x-slot:emptyActions>
        </x-kole::table>

    </div>

    @foreach ($paginator as $c)
        <x-kole::dialog :id="'wb-category-'.$c['id']" :title="$b('viewCategory')" icon="tags" size="small">
            <div class="demo-grid">
                <x-kole::details :label="$b('code')" :value="$c['code']" />
                <x-kole::details :label="$b('category')" :value="$c['name']" />
                <x-kole::details :label="$b('products')" :value="$c['products']" />
                <x-kole::details :label="$b('status')">
                    <x-kole::status :label="$c['active'] ? $b('active') : $b('inactive')" :severity="$c['active'] ? 'success' : 'neutral'" />
                </x-kole::details>
                <x-kole::details :label="$b('description')" :value="$c['description']" />
            </div>
            <x-slot:footer>
                <x-kole::button :label="$b('close')" severity="secondary" data-kl-close />
                <x-kole::button :label="$b('edit')" icon="pencil" severity="accent" data-kl-close :data-kl-toast="$json(['severity' => 'info', 'title' => $b('edit'), 'detail' => tc($c['name'])])" />
            </x-slot:footer>
        </x-kole::dialog>
    @endforeach
</x-layouts.demo>
