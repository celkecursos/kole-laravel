{{--
    Senha com botão de mostrar/ocultar e aviso de Caps Lock. Nunca volta
    preenchida depois de um erro de validação.

    <x-kole::campo-senha nome="password" rotulo="Senha" obrigatorio autocomplete="new-password" />
--}}
@props([
    'nome' => 'password',
    'rotulo' => 'Senha',
    'id' => null,
    'dica' => null,
    'erro' => null,
    'obrigatorio' => false,
    'revelavel' => true,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Campo::id($id, $nome);
    $msgId = $id.'-msg';
    $erro ??= \Celke\Kole\Campo::erro($nome, $bag);
    $desabilitado = (bool) $attributes->get('disabled');
    $input = $attributes->except(['class'])->class(['lp-input', 'lp-input--bare'])->merge([
        'id' => $id,
        'type' => 'password',
        'name' => \Celke\Kole\Campo::atributoNome($nome),
        'autocomplete' => 'current-password',
        'required' => $obrigatorio,
        'aria-required' => $obrigatorio ? 'true' : null,
        'aria-invalid' => $erro ? 'true' : null,
        'aria-describedby' => ($erro || $dica) ? $msgId : null,
        'data-lp-capslock' => true,
    ]);
@endphp
<div {{ $attributes->only('class')->class(['lp-senha']) }}>
    <x-kole::campo :rotulo="$rotulo" :for="$id" :msg-id="$msgId" :dica="$dica" :erro="$erro" :obrigatorio="$obrigatorio">
        <div @class(['lp-ctl-frame', 'lp-campo-frame', 'is-invalid' => $erro, 'is-disabled' => $desabilitado])>
            <input {{ $input }}>
            @if ($revelavel && ! $desabilitado)
                <button type="button" class="lp-ctl-suffix" data-lp-senha-revelar aria-label="Mostrar senha" aria-pressed="false" aria-controls="{{ $id }}">
                    <span data-lp-senha-ic="mostrar">{!! \Celke\Kole\Icones::svg('eye') !!}</span>
                    <span data-lp-senha-ic="ocultar" hidden>{!! \Celke\Kole\Icones::svg('eye-off') !!}</span>
                </button>
            @endif
        </div>
        <x-slot:depois>
            <span class="lp-campo-msg lp-campo-msg--aviso" data-lp-caps-aviso hidden>{!! \Celke\Kole\Icones::svg('triangle-alert') !!}<span>Caps Lock está ativado</span></span>
        </x-slot:depois>
    </x-kole::campo>
</div>
