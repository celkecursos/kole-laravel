{{-- kole-react demo/pages/solutions/clms/Email.tsx (Servers) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-clms.layout :title="$x('servers')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('servers')" icon="send" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('newServer')" icon="plus" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('newServer')])" /></x-slot:actions>
            {{ $x('serversText') }}
        </x-kole::page-header>
        <div class="clms-grid clms-grid--2">
            @foreach (C::SERVERS as $s)
                <x-kole::card class="clms-server" :title="$s['provider']" :subtitle="$x($s['type'])">
                    <x-slot:tools><x-kole::status :label="$x('on')" severity="success" /></x-slot:tools>
                    <div class="clms-details">
                        <span class="clms-detail"><small>{{ $x('sender') }}</small><strong>{{ $s['sender'] }}</strong></span>
                        <span class="clms-detail"><small>{{ $x('dailyLimit') }}</small><strong>{{ $x('perDay', ['n' => Format::number($s['limit'])]) }}</strong></span>
                    </div>
                    <x-kole::progress :label="$x('sentToday')" :value="$s['today']" :max="$s['limit']" show-value="end" height="sm" :format="fn ($v, $m) => Format::number($v).' / '.Format::number($m)" />
                    <x-slot:footer>
                        <x-kole::button :label="$x('testSend')" icon="send" appearance="outline" severity="secondary" :data-kl-toast="$json(['severity' => 'success', 'title' => $x('testSent'), 'detail' => $s['sender']])" />
                    </x-slot:footer>
                </x-kole::card>
            @endforeach
        </div>
    </div>
</x-clms.layout>
