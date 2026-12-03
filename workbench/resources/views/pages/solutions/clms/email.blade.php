{{-- kole-react demo/pages/solutions/clms/Email.tsx (Machines): the switch saves on change --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-clms.layout :title="$x('machines')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('machines')" icon="mail" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('newMachine')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('newMachine')])" /></x-slot:actions>
            {{ $x('machinesText') }}
        </x-kole::page-header>
        <x-kole::table :label="$x('machines')">
            <x-slot:header>
                <th scope="col">{{ $x('name') }}</th>
                <th scope="col" class="is-right" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('sequences') }}</th>
                <th scope="col" class="is-right" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('contacts') }}</th>
                <th scope="col" {!! Css::attr(['width' => '9rem']) !!}>{{ $x('statusLabel') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach (C::machines() as $m)
                <tr data-kl-row data-href="{{ url(C::url('/email/sequence')) }}">
                    <td class="is-featured">{{ $x($m['id']) }}</td>
                    <td class="is-right">{{ $m['emails'] }}</td>
                    <td class="is-right">{{ Format::number($m['contacts']) }}</td>
                    <td>
                        <form method="post" action="{{ url(C::url('/email/machine')) }}">
                            @csrf
                            <input type="hidden" name="machine" value="{{ $m['id'] }}">
                            <x-kole::checkbox-field name="on" appearance="switch" :label="$m['on'] ? $x('on') : $x('off')" :value="$m['on']" unchecked-value="0" data-kl-submit-on-change />
                        </form>
                    </td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="list" :label="$x('openSequence')" severity="primary" :href="C::url('/email/sequence')" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
