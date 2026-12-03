{{-- kole-react demo/pages/solutions/clms/Admin.tsx (Users): the filters are in the address (?q= &role= &status=), the server filters and pages --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $roleIds = array_column(C::ROLES, 'id');
    $f = [
        'q' => trim((string) request('q', '')),
        'role' => in_array(request('role'), $roleIds, true) ? request('role') : null,
        'status' => in_array(request('status'), ['on', 'off', 'pending'], true) ? request('status') : null,
    ];
    $list = collect(C::users())
        ->reject(fn ($u) => in_array($u['id'], C::state('removedUsers'), true))
        ->filter(fn ($u) => $f['q'] === '' || C::matches($u['name'].' '.$u['email'], $f['q']))
        ->filter(fn ($u) => ! $f['role'] || $u['role'] === $f['role'])
        ->filter(fn ($u) => ! $f['status'] || $u['status'] === $f['status'])
        ->values();
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($list->forPage($page, 10)->values(), $list->count(), 10, $page, ['path' => request()->url(), 'query' => request()->query()]);
    $applied = array_values(array_filter([
        $f['q'] !== '' ? ['field' => $x('name'), 'label' => $f['q'], 'removeHref' => request()->fullUrlWithoutQuery(['q', 'page'])] : null,
        $f['role'] ? ['field' => $x('role'), 'label' => C::roleName($f['role']), 'removeHref' => request()->fullUrlWithoutQuery(['role', 'page'])] : null,
        $f['status'] ? ['field' => $x('statusLabel'), 'label' => C::statusName($f['status']), 'removeHref' => request()->fullUrlWithoutQuery(['status', 'page'])] : null,
    ]));
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-clms.layout :title="$x('users')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('users')" icon="user" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('pdf')" icon="file-text" appearance="outline" severity="secondary"
                                :data-kl-toast="$json(['severity' => 'info', 'title' => $x('pdfGenerated'), 'detail' => $x('usersFound', ['n' => $list->count()])])" />
                <x-kole::button :label="$x('csv')" icon="download" appearance="outline" severity="secondary" :href="C::url('/admin/users/export').(request()->getQueryString() ? '?'.request()->getQueryString() : '')" />
                <x-kole::button :label="$x('new')" icon="plus" :href="C::url('/admin/users/new')" />
            </x-slot:actions>
            {{ $x('usersText') }}
        </x-kole::page-header>
        <x-kole::filter-bar :applied="$applied" :clear-href="request()->url()">
            <x-kole::text-field name="q" variant="inline" :label="$x('name')" :placeholder="$x('searchUsers')" :value="$f['q']" />
            <x-kole::select-field name="role" variant="inline" :label="$x('role')" :placeholder="$x('anyRole')" clear-button :value="$f['role']"
                                  :options="array_map(fn ($r) => ['value' => $r['id'], 'label' => $x($r['key'])], C::ROLES)" />
            <x-kole::select-field name="status" variant="inline" :label="$x('statusLabel')" :placeholder="$x('anyStatus')" clear-button :value="$f['status']"
                                  :options="array_map(fn ($s) => ['value' => $s, 'label' => C::statusName($s)], ['on', 'off', 'pending'])" />
        </x-kole::filter-bar>
        <x-kole::table :label="$x('users')" :paginator="$paginator" :empty-title="$x('noResults')" :empty-description="$x('noResultsText')" empty-icon="search">
            <x-slot:header>
                <th scope="col" {!! Css::attr(['width' => '5rem']) !!}>ID</th>
                <th scope="col">{{ $x('name') }}</th>
                <th scope="col">{{ $x('role') }}</th>
                <th scope="col">{{ $x('statusLabel') }}</th>
                <th scope="col" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('createdAt') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach ($paginator as $u)
                <tr data-kl-row data-href="{{ url(C::url('/admin/users/show')) }}">
                    <td>{{ $u['id'] }}</td>
                    <td>
                        <span class="clms-user">
                            <x-kole::avatar :name="$u['name']" size="2rem" />
                            <span class="clms-row-text"><strong>{{ $u['name'] }}</strong><small>{{ $u['email'] }}</small></span>
                        </span>
                    </td>
                    <td>{{ C::roleName($u['role']) }}</td>
                    <td><x-kole::status :label="C::statusName($u['status'])" :severity="C::STATUS_SEV[$u['status']]" /></td>
                    <td>{{ C::date($u['created']) }}</td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="eye" :label="$x('view')" :href="C::url('/admin/users/show')" />
                            <x-kole::row-action icon="pencil" :label="$x('edit')" severity="primary" :href="C::url('/admin/users/new')" />
                            <x-kole::row-action icon="trash-2" :label="$x('delete')" severity="danger" method="delete" :href="url(C::url('/admin/users/'.$u['id']))"
                                                :confirm="$x('deleteText')" :confirm-title="$x('deleteTitle', ['name' => $u['name']])" :confirm-label="$x('delete')" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
