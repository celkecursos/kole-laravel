{{-- kole-react demo/pages/solutions/clms/Videos.tsx (VimeoDownload): the download runs on the server
     (DemoClms::vimeoVideos); while it runs, workbench.js reads the page again ([data-wb-follow]) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $videos = C::vimeoVideos();
    $count = fn (string $s) => count(array_filter($videos, fn ($v) => $v['state'] === $s));
    $downloading = $count('vDownloading') > 0;
    $start = url(C::url('/videos/vimeo/start'));
    $sync = url(C::url('/videos/vimeo/sync'));
@endphp
<x-clms.layout :title="$x('vimeo')">
    <div class="demo-stack" data-wb-follow @if ($downloading) data-wb-busy @endif data-wb-done-toast="{{ $x('downloadsDone') }}">
        <x-kole::page-header :title="$x('vimeo')" icon="download" breadcrumb>{{ $x('vimeoText') }}</x-kole::page-header>
        <div class="clms-actions-bar">
            <form id="clms-vimeo-sync" method="post" action="{{ $sync }}" hidden>@csrf<input type="hidden" name="kind" value="sync"></form>
            <form id="clms-vimeo-check" method="post" action="{{ $sync }}" hidden>@csrf<input type="hidden" name="kind" value="check"></form>
            <form id="clms-vimeo-retry" method="post" action="{{ $start }}" hidden>@csrf<input type="hidden" name="state" value="vError"></form>
            <form id="clms-vimeo-pending" method="post" action="{{ $start }}" hidden>@csrf<input type="hidden" name="state" value="vPending"></form>
            <x-kole::button type="submit" form="clms-vimeo-sync" :label="$x('syncCatalog')" icon="refresh-cw" appearance="outline" severity="secondary" :disabled="$downloading" />
            <x-kole::button type="submit" form="clms-vimeo-check" :label="$x('checkFiles')" icon="list-checks" appearance="outline" severity="secondary" :disabled="$downloading" />
            <x-kole::button type="submit" form="clms-vimeo-retry" :label="$x('retryAll')" icon="rotate-ccw" appearance="outline" severity="danger" :disabled="! $count('vError') || $downloading" />
            <x-kole::button type="submit" form="clms-vimeo-pending" :label="$x('downloadPending')" icon="download" :disabled="! $count('vPending') || $downloading" />
        </div>
        <x-kole::stat-group>
            <x-kole::stat :label="$x('catalog')" icon="video" color="var(--chart-1)" :value="(string) count($videos)" />
            <x-kole::stat :label="$x('downloaded')" icon="circle-check" color="var(--success-solid)" :value="(string) $count('vDownloaded')" />
            <x-kole::stat :label="$x('pendingDl')" icon="clock" color="var(--warning-solid)" :value="(string) ($count('vPending') + $count('vDownloading'))" />
            <x-kole::stat :label="$x('withError')" icon="circle-alert" color="var(--danger-solid)" :value="(string) $count('vError')" />
        </x-kole::stat-group>
        <x-kole::table :label="$x('vimeo')">
            <x-slot:header>
                <th scope="col" {!! Css::attr(['width' => '9rem']) !!}>{{ $x('vimeoId') }}</th>
                <th scope="col">{{ $x('lesson') }}</th>
                <th scope="col" class="is-right" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('size') }}</th>
                <th scope="col" {!! Css::attr(['width' => '12rem']) !!}>{{ $x('statusLabel') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach ($videos as $v)
                <tr>
                    <td>{{ $v['id'] }}</td>
                    <td class="is-featured">{{ $x($v['lesson']) }}</td>
                    <td class="is-right">{{ Format::number(C::mb($v['minutes'])) }} MB</td>
                    <td>
                        @if ($v['state'] === 'vDownloading')
                            <x-kole::progress :value="$v['progress']" height="sm" animated show-value="end" />
                        @else
                            <x-kole::status :label="$x($v['state'])" :severity="C::DL_SEV[$v['state']]" />
                        @endif
                    </td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            @if ($v['state'] === 'vError')
                                <x-kole::row-action icon="refresh-cw" :label="$x('retry')" severity="danger" method="post" :href="$start.'?state=vError&id='.$v['id']" />
                            @elseif ($v['state'] === 'vPending')
                                <x-kole::row-action icon="download" :label="$x('downloadOne')" severity="primary" method="post" :href="$start.'?state=vPending&id='.$v['id']" />
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-clms.layout>
