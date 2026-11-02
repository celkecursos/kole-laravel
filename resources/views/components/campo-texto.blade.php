{{--
    Campo de texto ligado ao formulário do Laravel: o valor vem do old() (depois
    de um erro de validação) ou de `valor`, e o erro vem do $errors.

    <x-kole::campo-texto nome="email" rotulo="E-mail" tipo="email" :valor="$user->email" obrigatorio class="lp-col-2" />

    `nome` aceita ponto (endereco.cidade → endereco[cidade]). `class` vai na
    moldura (larguras lp-col-2, lp-col-3, lp-col-full); os outros atributos
    (placeholder, maxlength, autocomplete, disabled…) vão no <input>.
    Slot `sufixo`: conteúdo depois do valor (ex.: botão).
--}}
@props([
    'nome' => null,
    'rotulo' => null,
    'valor' => null,
    'tipo' => 'text',
    'id' => null,
    'dica' => null,
    'erro' => null,
    'aviso' => null,
    'obrigatorio' => false,
    'icone' => null,
    'prefixo' => null,
    'variante' => 'campo',
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Campo::id($id, $nome);
    $msgId = $id.'-msg';
    $erro ??= \Celke\Kole\Campo::erro($nome, $bag);
    // senha nunca volta preenchida
    $valorFinal = $tipo === 'password' ? null : \Celke\Kole\Campo::valor($nome, $valor);
    $inline = $variante === 'inline';
    $temSufixo = isset($sufixo) && $sufixo->isNotEmpty();
    $emMoldura = ! $inline && ($prefixo !== null || $temSufixo);
    $desabilitado = (bool) $attributes->get('disabled');
    $input = $attributes->except(['class'])->class(['lp-input', 'lp-input--bare' => $inline || $emMoldura])->merge([
        'id' => $id,
        'type' => $tipo,
        'name' => \Celke\Kole\Campo::atributoNome($nome),
        'value' => is_scalar($valorFinal) ? (string) $valorFinal : null,
        'required' => $obrigatorio,
        'aria-required' => $obrigatorio ? 'true' : null,
        'aria-invalid' => $erro ? 'true' : null,
        'aria-describedby' => ($erro || $aviso || $dica) ? $msgId : null,
    ]);
@endphp
<x-kole::campo :rotulo="$rotulo" :for="$id" :msg-id="$msgId" :dica="$dica" :erro="$erro" :aviso="$aviso"
               :obrigatorio="$obrigatorio" :variante="$variante" :class="$attributes->get('class')">
    @if ($emMoldura)
        <div @class(['lp-ctl-frame', 'lp-campo-frame', 'is-invalid' => $erro, 'is-disabled' => $desabilitado])>
            {!! \Celke\Kole\Icones::svg($icone, 'lp-campo-frame-ic') !!}
            @if ($prefixo !== null)
                <span class="lp-campo-prefixo">{{ $prefixo }}</span>
            @endif
            <input {{ $input }}>
            {{ $sufixo ?? '' }}
        </div>
    @else
        <div @class(['lp-campo-texto', 'lp-campo-texto--inline' => $inline, 'tem-icone' => (bool) $icone])>
            {!! \Celke\Kole\Icones::svg($icone, 'lp-campo-texto-ic') !!}
            <input {{ $input }}>
        </div>
    @endif
</x-kole::campo>
