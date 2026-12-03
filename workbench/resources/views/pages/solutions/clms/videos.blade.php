{{-- kole-react demo/pages/solutions/clms/Videos.tsx (VideoAnalysis): the batch is in the address (?batch=) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $batches = C::batchOptions();
    $batch = C::batch($batches[0]['value']);
    $shift = array_search($batch, array_column($batches, 'value'), true);
    $rows = array_map(fn ($l, $i) => ['state' => C::videoState($i + $shift)] + $l, C::lessons(), array_keys(C::lessons()));
    $count = fn (string $s) => (string) count(array_filter($rows, fn ($r) => $r['state'] === $s));
    $sev = ['withVideo' => 'success', 'onVimeo' => 'warning', 'withoutVideo' => 'danger'];
@endphp
<x-clms.layout :title="$x('analysis')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('analysis')" icon="video" breadcrumb>{{ $x('analysisText') }}</x-kole::page-header>
        <form class="clms-toolbar clms-toolbar--start" method="get">
            <x-kole::select-field name="batch" :label="$x('chooseBatch')" :options="$batches" :value="$batch" :placeholder="false" data-kl-submit-on-change />
        </form>
        <x-kole::stat-group>
            <x-kole::stat :label="$x('withVideo')" icon="circle-check" color="var(--success-solid)" :value="$count('withVideo')" />
            <x-kole::stat :label="$x('onVimeo')" icon="cloud-upload" color="var(--warning-solid)" :value="$count('onVimeo')" />
            <x-kole::stat :label="$x('withoutVideo')" icon="circle-alert" color="var(--danger-solid)" :value="$count('withoutVideo')" />
        </x-kole::stat-group>
        <x-kole::table :label="$x('analysis')">
            <x-slot:header>
                <th scope="col">{{ $x('module') }}</th>
                <th scope="col">{{ $x('lesson') }}</th>
                <th scope="col" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('duration') }}</th>
                <th scope="col" class="is-right" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('size') }}</th>
                <th scope="col" {!! Css::attr(['width' => '10rem']) !!}>{{ $x('video') }}</th>
            </x-slot:header>
            @foreach ($rows as $r)
                <tr>
                    <td>{{ $x($r['module']) }}</td>
                    <td class="is-featured">{{ $x($r['id']) }}</td>
                    <td>{{ $r['minutes'] }} min</td>
                    <td class="is-right">{{ $r['state'] === 'withoutVideo' ? '—' : Format::number(C::mb($r['minutes'])).' MB' }}</td>
                    <td><x-kole::status :label="$x($r['state'])" :severity="$sev[$r['state']]" /></td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
