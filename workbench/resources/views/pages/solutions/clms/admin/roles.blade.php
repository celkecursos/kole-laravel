{{-- kole-react demo/pages/solutions/clms/Admin.tsx (Roles) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $total = array_sum(array_map(fn ($g) => count($g['perms']), C::GROUPS));
    $perms = C::permissions();
    $users = C::users();
@endphp
<x-clms.layout :title="$x('roles')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('roles')" icon="shield-check" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('editPermissions')" icon="pencil" :href="C::url('/admin/permissions')" /></x-slot:actions>
            {{ $x('rolesText') }}
        </x-kole::page-header>
        <x-kole::table :label="$x('roles')">
            <x-slot:header>
                <th scope="col">{{ $x('name') }}</th>
                <th scope="col" class="is-right">{{ $x('usersCount') }}</th>
                <th scope="col" class="is-right">{{ $x('permissionsCount') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach (C::ROLES as $r)
                <tr data-kl-row data-href="{{ url(C::url('/admin/permissions')) }}">
                    <td class="is-featured">{{ $x($r['key']) }}</td>
                    <td class="is-right">{{ $r['id'] === 'student' ? 1238 : count(array_filter($users, fn ($u) => $u['role'] === $r['id'])) }}</td>
                    <td class="is-right">{{ ! empty($r['locked']) ? $total : count($perms[$r['id']] ?? []) }}</td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="pencil" :label="$x('editPermissions')" severity="primary" :href="C::url('/admin/permissions')" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
