{{-- kole-react demo/pages/solutions/clms/Import.tsx (ImportPanel): the steps run on the server (DemoClms::importSteps);
     while there is a step in the queue, workbench.js reads the page again and swaps [data-wb-follow] --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $steps = C::importSteps();
    $busy = C::importBusy($steps);
    $doneSteps = count(array_filter($steps, fn ($s) => $s['state'] === 'done'));
    $records = array_sum(array_column($steps, 'done'));
    $errors = array_values(array_filter($steps, fn ($s) => $s['state'] === 'error'));
    $queue = url(C::url('/import/queue'));
@endphp
<x-clms.layout :title="$x('importTitle')">
    <div class="demo-stack" data-wb-follow @if ($busy) data-wb-busy @endif @if ($doneSteps === count($steps)) data-wb-done-toast="{{ $x('importFinished') }}" @endif>
        <x-kole::page-header :title="$x('importTitle')" icon="download" breadcrumb>
            <x-slot:actions>
                <form id="clms-import-reset" method="post" action="{{ url(C::url('/import/reset')) }}" hidden>@csrf</form>
                <form id="clms-import-all" method="post" action="{{ $queue }}" hidden>@csrf<input type="hidden" name="step" value="all"></form>
                <x-kole::button type="submit" form="clms-import-reset" :label="$x('reset')" icon="rotate-ccw" appearance="outline" severity="secondary" :disabled="$busy" />
                <x-kole::button type="submit" form="clms-import-all" :label="$x('importAll')" icon="play" :disabled="$busy || $doneSteps === count($steps)" />
            </x-slot:actions>
            {{ $x('importText') }}
        </x-kole::page-header>
        <x-kole::stat-group>
            <x-kole::stat :label="$x('stepsDone')" icon="list-checks" color="var(--success-solid)" :value="$doneSteps.' / '.count($steps)" />
            <x-kole::stat :label="$x('recordsImported')" icon="layers" color="var(--chart-1)" :value="Format::number($records)" />
            <x-kole::stat :label="$x('errorsLabel')" icon="circle-alert" color="var(--danger-solid)" :value="(string) count($errors)" />
        </x-kole::stat-group>
        @if ($errors)
            <x-kole::alert severity="danger" :title="$x($errors[0]['id'])">{{ $x('importError') }}</x-kole::alert>
        @endif
        <x-kole::progress :value="$records" :max="array_sum(array_column($steps, 'total'))" show-value="end" :animated="$busy" :label="$x('recordsImported')" :format="fn ($v, $m) => round($v / $m * 100).'%'" />
        <x-kole::table :label="$x('importTitle')">
            <x-slot:header>
                <th scope="col" {!! Css::attr(['width' => '3rem']) !!}>#</th>
                <th scope="col">{{ $x('importStep') }}</th>
                <th scope="col" {!! Css::attr(['width' => '9rem']) !!}>{{ $x('statusLabel') }}</th>
                <th scope="col" {!! Css::attr(['width' => '16rem']) !!}>{{ $x('recordsLabel') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach ($steps as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="is-featured">{{ $x($s['id']) }}</td>
                    <td><x-kole::status :label="$x(C::IMPORT_LABEL[$s['state']])" :severity="C::IMPORT_SEV[$s['state']]" /></td>
                    <td>
                        <div class="clms-step-progress">
                            <x-kole::progress :value="$s['done']" :max="$s['total']" height="sm" :color="$s['state'] === 'error' ? 'danger' : ($s['state'] === 'done' ? 'success' : 'primary')" :animated="$s['state'] === 'running'" />
                            <small>{{ $x('records', ['done' => Format::number($s['done']), 'total' => Format::number($s['total'])]) }}</small>
                        </div>
                    </td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            @if ($s['state'] === 'error')
                                <x-kole::row-action icon="refresh-cw" :label="$x('retry')" severity="danger" method="post" :href="$queue.'?step='.$s['id']" />
                            @else
                                <x-kole::row-action icon="play" :label="$x('importStep').' '.$x($s['id'])" severity="primary" method="post" :href="$queue.'?step='.$s['id']" />
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
