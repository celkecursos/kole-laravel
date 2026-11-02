{{--
    <x-kole::alerta severidade="warn" titulo="Atenção" mensagem="Prazo termina hoje." dispensavel />
    Slots: conteúdo (mensagem), `acoes`.
--}}
@props([
    'severidade' => 'info',
    'aparencia' => 'suave',
    'formato' => 'padrao',
    'sombra' => null,
    'titulo' => null,
    'mensagem' => null,
    'icone' => null,
    'posicaoAcoes' => null,
    'dispensavel' => false,
    'botaoFechar' => 'simples',
])
@php
    $icones = ['pri' => 'info', 'destaque' => 'circle-alert', 'ok' => 'circle-check', 'info' => 'info', 'warn' => 'triangle-alert', 'err' => 'circle-x', 'neutral' => 'info'];
    $severidade = array_key_exists($severidade, $icones) ? $severidade : 'info';
    $aparencia = in_array($aparencia, ['suave', 'solido', 'contorno', 'destaque', 'faixa', 'cartao'], true) ? $aparencia : 'suave';
    $iconeFinal = $icone === false ? null : ($icone ?? $icones[$severidade]);
    $temAcoes = isset($acoes) && $acoes->isNotEmpty();
    $acoesAbaixo = ($posicaoAcoes ?? (($aparencia === 'cartao' || $titulo) ? 'abaixo' : 'lado')) === 'abaixo';
    $temTexto = $mensagem || $slot->isNotEmpty();
@endphp
<div {{ $attributes->class([
        'lp-alerta',
        "lp-alerta--{$aparencia}",
        'lp-alerta--pilula' => $formato === 'pilula',
        "lp-alerta--sombra-{$sombra}" => in_array($sombra, ['pequena', 'media', 'grande'], true),
        'tem-titulo' => (bool) $titulo,
        'tem-fechar' => $dispensavel,
    ]) }} data-cor="{{ $severidade }}" role="{{ $severidade === 'err' ? 'alert' : 'status' }}">
    @php
        $fechar = $dispensavel
            ? '<button type="button" class="lp-alerta-fechar'.($botaoFechar === 'circulo' ? ' lp-alerta-fechar--circulo' : '').'" aria-label="Fechar alerta" data-lp-alerta-fechar>'.\Celke\Kole\Icones::svg('x').'</button>'
            : '';
    @endphp
    @if ($aparencia === 'faixa')
        <div class="lp-alerta-faixa">
            {!! \Celke\Kole\Icones::svg($iconeFinal, 'lp-alerta-ic') !!}
            <span class="lp-alerta-tit">{{ $titulo }}</span>
            {!! $fechar !!}
        </div>
        <div class="lp-alerta-corpo">
            @if ($temTexto)
                <span class="lp-alerta-txt">{{ $mensagem }}{{ $slot }}</span>
            @endif
            @if ($temAcoes)
                <span @class(['lp-alerta-acoes', 'lp-alerta-acoes--abaixo' => $acoesAbaixo])>{{ $acoes }}</span>
            @endif
        </div>
    @else
        <span class="lp-alerta-msg">
            {!! \Celke\Kole\Icones::svg($iconeFinal, 'lp-alerta-ic') !!}
            <span class="lp-alerta-conteudo">
                @if ($titulo)
                    <span class="lp-alerta-tit">{{ $titulo }}</span>
                @endif
                @if ($temTexto)
                    <span class="lp-alerta-txt">{{ $mensagem }}{{ $slot }}</span>
                @endif
                @if ($temAcoes && $acoesAbaixo)
                    <span class="lp-alerta-acoes lp-alerta-acoes--abaixo">{{ $acoes }}</span>
                @endif
            </span>
        </span>
        @if ($temAcoes && ! $acoesAbaixo)
            <span class="lp-alerta-acoes">{{ $acoes }}</span>
        @endif
        {!! $fechar !!}
    @endif
</div>
