{{--
    Permissions × roles (same as kole-react's PermissionMatrix): one checkbox per cell, the
    group's row checks all its permissions for a role, and a locked role (e.g. super admin)
    shows everything checked and fixed. Goes inside a form: each role sends
    `{name}[role][]` = permission id (a locked role sends nothing).

    <form method="POST" action="{{ route('roles.permissions.update') }}">
        @csrf @method('PUT')
        <x-kole::permission-matrix :roles="$roles" :groups="$groups" :value="$value" />
        <x-kole::button type="submit" label="Salvar" />
    </form>

    `roles`: [['id' => 'admin', 'name' => 'Administrador', 'locked' => false], …]
    `groups`: [['id' => 'users', 'label' => 'Usuários', 'permissions' => [['id' => 'users.view', 'label' => 'Listar', 'description' => 'users.view'], …]], …]
    `value`: ['admin' => ['users.view', …], …]. `readOnly`: only shows.
    Each change fires `kl-permission-change` on the matrix (detail: role, permissions, granted).
--}}
@props([
    'roles' => [],
    'groups' => [],
    'value' => [],
    'name' => 'permissions',
    'readOnly' => false,
    'label' => null,
])
@php
    $value = \Celke\Kole\Field::value($name, $value) ?? [];
    $has = fn ($role, $id) => ! empty($role['locked']) || in_array($id, (array) ($value[$role['id']] ?? []), true);
@endphp
<div {{ $attributes->class(['kl-perm']) }} role="region" aria-label="{{ $label ?? __('kole::messages.permissionMatrix.label') }}" tabindex="0" data-kl-perm>
    <table class="kl-perm-table">
        <thead>
            <tr>
                <th scope="col" class="kl-perm-name">{{ __('kole::messages.permissionMatrix.permission') }}</th>
                @foreach ($roles as $r)
                    @php $lockedText = ! empty($r['locked']) ? __('kole::messages.permissionMatrix.locked', ['role' => $r['name']]) : null; @endphp
                    {{-- no space between the name and the lock (it would widen the column) --}}
                    <th scope="col" class="kl-perm-role"><span>{{ $r['name'] }}</span>@if ($lockedText)<span class="kl-perm-lock" title="{{ $lockedText }}">{!! \Celke\Kole\Icons::svg('lock') !!}<span class="kl-sr">{{ $lockedText }}</span></span>@endif</th>
                @endforeach
            </tr>
        </thead>
        @foreach ($groups as $g)
            @php $ids = array_column($g['permissions'] ?? [], 'id'); @endphp
            <tbody data-kl-perm-group>
                <tr class="kl-perm-group">
                    <th scope="rowgroup" class="kl-perm-name">{{ $g['label'] }}</th>
                    @foreach ($roles as $r)
                        @php
                            $count = count(array_filter($ids, fn ($id) => $has($r, $id)));
                            $disabled = $readOnly || ! empty($r['locked']);
                        @endphp
                        <td class="kl-perm-cell">
                            <label @class(['kl-table-select', 'is-disabled' => $disabled])>
                                <input type="checkbox" class="kl-table-select-in" data-kl-perm-all="{{ $r['id'] }}"
                                       aria-label="{{ __('kole::messages.permissionMatrix.all', ['group' => $g['label'], 'role' => $r['name']]) }}"
                                       @checked($ids && $count === count($ids)) @disabled($disabled)
                                       @if ($count > 0 && $count < count($ids)) data-kl-indeterminate @endif>
                                <span class="kl-table-select-visual" aria-hidden="true"></span>
                            </label>
                        </td>
                    @endforeach
                </tr>
                @foreach ($g['permissions'] ?? [] as $p)
                    <tr>
                        <th scope="row" class="kl-perm-name kl-perm-permission">
                            <span>{{ $p['label'] }}</span>
                            @if (! empty($p['description']))
                                <small>{{ $p['description'] }}</small>
                            @endif
                        </th>
                        @foreach ($roles as $r)
                            @php $disabled = $readOnly || ! empty($r['locked']); @endphp
                            <td class="kl-perm-cell">
                                <label @class(['kl-table-select', 'is-disabled' => $disabled])>
                                    <input type="checkbox" class="kl-table-select-in" data-kl-perm-role="{{ $r['id'] }}"
                                           @unless ($disabled) name="{{ $name }}[{{ $r['id'] }}][]" @endunless value="{{ $p['id'] }}"
                                           aria-label="{{ __('kole::messages.permissionMatrix.cell', ['permission' => $p['label'], 'role' => $r['name']]) }}"
                                           @checked($has($r, $p['id'])) @disabled($disabled)>
                                    <span class="kl-table-select-visual" aria-hidden="true"></span>
                                </label>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        @endforeach
    </table>
    @foreach ($roles as $r)
        @unless (! empty($r['locked']) || $readOnly)
            {{-- a role with nothing checked still arrives (as an empty list) --}}
            <input type="hidden" name="{{ $name }}[{{ $r['id'] }}][]" value="">
        @endunless
    @endforeach
</div>
