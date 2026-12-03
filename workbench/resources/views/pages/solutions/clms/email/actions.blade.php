{{-- kole-react demo/pages/solutions/clms/Email.tsx (Actions) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-clms.layout :title="$x('actionsTitle')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('actionsTitle')" icon="repeat" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('newAction')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('newAction')])" /></x-slot:actions>
            {{ $x('actionsText') }}
        </x-kole::page-header>
        <x-kole::table :label="$x('actionsTitle')">
            <x-slot:header>
                <th scope="col">{{ $x('name') }}</th>
                <th scope="col">{{ $x('trigger') }}</th>
                <th scope="col">{{ $x('action') }}</th>
                <th scope="col" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('recursive') }}</th>
                <th scope="col" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('statusLabel') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach (C::ACTIONS as $a)
                <tr>
                    <td class="is-featured">{{ $x($a['id']) }}</td>
                    <td>{{ $x($a['id'].'T') }}</td>
                    <td>{{ $x($a['id'].'A') }}</td>
                    <td>{{ $a['recursive'] ? $x('yes') : $x('no') }}</td>
                    <td><x-kole::status :label="$a['on'] ? $x('on') : $x('off')" :severity="$a['on'] ? 'success' : 'neutral'" /></td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="pencil" :label="$x('edit')" severity="primary" :data-kl-toast="$json(['severity' => 'info', 'title' => $x($a['id'])])" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
