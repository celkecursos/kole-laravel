{{-- kole-react demo/pages/solutions/clms/Email.tsx (Sequence): up/down changes the order, "Save" confirms it --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
    $list = C::sequence();
    $changed = C::state('seqChanged');
    $sent = array_sum(array_column($list, 'sent'));
    $percent = fn (float $v) => Format::number($v, 0, 1).'%';
    $move = url(C::url('/email/sequence/move'));
@endphp
<x-clms.layout :title="$x('mach1')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('mach1')" icon="list" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('machines')" icon="arrow-left" appearance="outline" severity="secondary" :href="C::url('/email')" />
                @if ($changed)
                    <form id="clms-seq-save" method="post" action="{{ url(C::url('/email/sequence/save')) }}" hidden>@csrf</form>
                    <x-kole::button type="submit" form="clms-seq-save" :label="$x('save')" icon="check" />
                @endif
                <x-kole::button :label="$x('newEmail')" icon="plus" :appearance="$changed ? 'outline' : 'solid'" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('newEmail')])" />
            </x-slot:actions>
            {{ $x('sequenceText') }}
        </x-kole::page-header>
        <x-kole::stat-group>
            <x-kole::stat :label="$x('totalContacts')" icon="user" color="var(--chart-1)" :value="Format::number(1842)" />
            <x-kole::stat :label="$x('sent')" icon="send" color="var(--chart-2)" :value="Format::number($sent)" />
            <x-kole::stat :label="$x('openRate')" icon="mail" color="var(--success-solid)" :value="$percent(C::pct(array_sum(array_column($list, 'opens')), $sent))" />
            <x-kole::stat :label="$x('clickRate')" icon="arrow-right" color="var(--chart-3)" :value="$percent(C::pct(array_sum(array_column($list, 'clicks')), $sent))" />
        </x-kole::stat-group>
        <x-kole::table :label="$x('sequence')">
            <x-slot:header>
                <th scope="col" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('sendAfter') }}</th>
                <th scope="col">{{ $x('emailTitle') }}</th>
                <th scope="col" class="is-right">{{ $x('sent') }}</th>
                <th scope="col" {!! Css::attr(['width' => '11rem']) !!}>{{ $x('opens') }}</th>
                <th scope="col" {!! Css::attr(['width' => '11rem']) !!}>{{ $x('clicks') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach ($list as $i => $e)
                <tr>
                    <td><x-kole::badge appearance="soft" format="pill" :color="$e['day'] ? 'neutral' : 'primary'" :label="$e['day'] ? $x('dayN', ['n' => $e['day']]) : $x('immediately')" /></td>
                    <td class="is-featured">{{ $x($e['id']) }}</td>
                    <td class="is-right">{{ Format::number($e['sent']) }}</td>
                    <td><x-kole::progress :value="C::pct($e['opens'], $e['sent'])" color="success" height="sm" show-value="end" :format="fn ($v) => $percent($v)" /></td>
                    <td><x-kole::progress :value="C::pct($e['clicks'], $e['sent'])" height="sm" show-value="end" :format="fn ($v) => $percent($v)" /></td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="arrow-up" :label="$x('moveUp', ['name' => $x($e['id'])])" method="post" :href="$move.'?index='.$i.'&dir=up'" />
                            <x-kole::row-action icon="arrow-down" :label="$x('moveDown', ['name' => $x($e['id'])])" method="post" :href="$move.'?index='.$i.'&dir=down'" />
                            <x-kole::row-action icon="pencil" :label="$x('edit')" severity="primary" :data-kl-toast="$json(['severity' => 'info', 'title' => $x($e['id'])])" />
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
