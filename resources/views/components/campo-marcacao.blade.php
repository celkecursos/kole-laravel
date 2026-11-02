{{--
    Checkbox (`aparencia="chave"` = interruptor).

    <x-kole::campo-marcacao nome="ativo" rotulo="Usuário ativo" :valor="$user->ativo" aparencia="chave" />

    Desmarcado envia `desmarcado` ('0' por padrão) num hidden antes do
    checkbox, para o controller receber o campo sempre; `:desmarcado="null"` tira.
--}}
@props([
    'nome' => null,
    'rotulo' => null,
    'valor' => false,
    'valorMarcado' => '1',
    'desmarcado' => '0',
    'aparencia' => 'caixa',
    'id' => null,
    'dica' => null,
    'erro' => null,
    'obrigatorio' => false,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Campo::id($id, $nome);
    $msgId = $id.'-msg';
    $erro ??= \Celke\Kole\Campo::erro($nome, $bag);
    $chave = \Celke\Kole\Campo::chave($nome);
    $marcado = \Celke\Kole\Campo::enviado() && $chave
        ? (string) old($chave) === (string) $valorMarcado
        : (bool) $valor;
    $nomeAtributo = \Celke\Kole\Campo::atributoNome($nome);
    $input = $attributes->except(['class'])->class(['lp-marc-in'])->merge([
        'id' => $id,
        'type' => 'checkbox',
        'name' => $nomeAtributo,
        'value' => (string) $valorMarcado,
        'checked' => $marcado,
        'role' => $aparencia === 'chave' ? 'switch' : null,
        'aria-required' => $obrigatorio ? 'true' : null,
        'aria-invalid' => $erro ? 'true' : null,
        'aria-describedby' => ($erro || $dica) ? $msgId : null,
    ]);
@endphp
<div {{ $attributes->only('class')->class(['lp-marc-wrap']) }}>
    @if ($nomeAtributo && $desmarcado !== null)
        <input type="hidden" name="{{ $nomeAtributo }}" value="{{ $desmarcado }}">
    @endif
    <label @class(['lp-marc', 'lp-marc--chave' => $aparencia === 'chave'])>
        <input {{ $input }}>
        <span class="lp-marc-visual" aria-hidden="true"></span>
        @if ($rotulo)
            <span class="lp-marc-rotulo">{{ $rotulo }}@if ($obrigatorio)<span class="lp-campo-req" aria-hidden="true">*</span>@endif</span>
        @endif
    </label>
    @if ($erro)
        <span class="lp-campo-msg lp-campo-msg--err" role="alert" id="{{ $msgId }}">{{ $erro }}</span>
    @elseif ($dica)
        <span class="lp-campo-msg lp-campo-msg--dica" id="{{ $msgId }}">{{ $dica }}</span>
    @endif
</div>
