{{-- kole-react demo/pages/solutions/clms/Admin.tsx (Permissions): the matrix is a form; the pending changes are counted in the browser (workbench.js) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $groups = array_map(fn ($g) => ['id' => $g['id'], 'label' => $x($g['key']), 'permissions' => array_map(fn ($p) => ['id' => $p[0], 'label' => $x($p[1]), 'description' => $p[0]], $g['perms'])], C::GROUPS);
@endphp
<x-clms.layout :title="$x('permissions')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('permissions')" icon="shield-check" breadcrumb>
            <x-slot:actions>
                <span class="clms-note" hidden data-wb-perm-count="{{ $x('pendingChanges', ['n' => '{n}']) }}"></span>
                <x-kole::button :label="$x('discard')" appearance="outline" severity="secondary" disabled data-wb-perm-discard />
                <x-kole::button type="submit" form="clms-perms" :label="$x('save')" icon="check" disabled data-wb-perm-save />
            </x-slot:actions>
            {{ $x('permissionsText') }}
        </x-kole::page-header>
        <form id="clms-perms" method="POST" action="{{ url(C::url('/admin/permissions')) }}" data-wb-perms>
            @csrf
            <x-kole::permission-matrix :roles="array_map(fn ($r) => ['id' => $r['id'], 'name' => $x($r['key']), 'locked' => ! empty($r['locked'])], C::ROLES)"
                                       :groups="$groups" :value="C::permissions()" />
        </form>
    </div>
</x-clms.layout>
