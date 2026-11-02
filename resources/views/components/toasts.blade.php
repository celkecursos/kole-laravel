{{--
    Avisos no canto da tela. Mostra as mensagens da sessão configuradas em
    config('kole.flash') — ex.: return back()->with('sucesso', 'Salvo.') — e os
    de Kole.toast({ severidade: 'ok', titulo: 'Salvo' }). A <x-kole::estrutura>
    já inclui; em página sem ela, coloque uma vez.

    A mensagem pode ser texto ou ['titulo' => …, 'detalhe' => …].
--}}
@props(['posicao' => 'topo-direita'])
@once
    @php
        $icones = ['ok' => 'circle-check', 'info' => 'info', 'warn' => 'triangle-alert', 'err' => 'circle-x'];
        $posicoes = ['topo-esquerda', 'topo-centro', 'topo-direita', 'meio-esquerda', 'meio-centro', 'meio-direita', 'base-esquerda', 'base-centro', 'base-direita'];
        $posicao = in_array($posicao, $posicoes, true) ? $posicao : 'topo-direita';
        $mensagens = [];
        if (app()->bound('session.store')) {
            foreach ((array) config('kole.flash', []) as $chave => $sev) {
                $valor = session($chave);
                if ($valor === null || $valor === '' || ! isset($icones[$sev])) {
                    continue;
                }
                foreach (is_array($valor) && ! isset($valor['titulo']) ? $valor : [$valor] as $m) {
                    $mensagens[] = is_array($m)
                        ? ['sev' => $sev, 'titulo' => (string) ($m['titulo'] ?? ''), 'detalhe' => isset($m['detalhe']) ? (string) $m['detalhe'] : null]
                        : ['sev' => $sev, 'titulo' => (string) $m, 'detalhe' => null];
                }
            }
        }
    @endphp
    <div data-lp-toasts>
        <div class="lp-sr" aria-live="polite" data-lp-toasts-vivo>
            @foreach ($mensagens as $m)
                @if ($m['sev'] !== 'err'){{ $m['titulo'] }}. {{ $m['detalhe'] }}@endif
            @endforeach
        </div>
        <div class="lp-toasts lp-toasts--{{ $posicao }}">
            @foreach ($mensagens as $m)
                @include('kole::partials.toast', ['sev' => $m['sev'], 'titulo' => $m['titulo'], 'detalhe' => $m['detalhe'], 'icone' => $icones[$m['sev']], 'duracao' => $m['sev'] === 'err' ? 8000 : 5000])
            @endforeach
        </div>
        @foreach ($icones as $sev => $icone)
            <template data-lp-toast-modelo="{{ $sev }}">@include('kole::partials.toast', ['sev' => $sev, 'titulo' => '', 'detalhe' => '', 'icone' => $icone, 'duracao' => null])</template>
        @endforeach
    </div>
@endonce
