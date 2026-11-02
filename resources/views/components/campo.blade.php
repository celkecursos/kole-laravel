{{--
    Moldura de campo: rótulo, asterisco de obrigatório e erro/aviso/dica.
    Os campos prontos (campo-texto, campo-select…) já a usam; use direto para
    envolver um controle próprio:

    <x-kole::campo rotulo="Cor" for="cor" :erro="$errors->first('cor')">
        <input id="cor" name="cor" type="color" class="lp-input">
    </x-kole::campo>
--}}
@props([
    'rotulo' => null,
    'for' => null,
    'msgId' => null,
    'dica' => null,
    'erro' => null,
    'aviso' => null,
    'obrigatorio' => false,
    'variante' => 'campo',
])
@php
    $inline = $variante === 'inline';
    $msgId ??= $for ? $for.'-msg' : null;
@endphp
<div {{ $attributes->class(['lp-campo', 'lp-campo--inline' => $inline, 'is-invalid' => $inline && $erro]) }}
     @if ($inline && ($erro || $aviso)) title="{{ $erro ?: $aviso }}" @endif>
    @if ($rotulo)
        @if ($inline)
            <label class="lp-campo-rotulo-inline" @if ($for) for="{{ $for }}" @endif>{{ $rotulo }}@if ($obrigatorio)<span class="lp-campo-req" aria-hidden="true">*</span>@endif:</label>
        @else
            <label class="lp-campo-rotulo" @if ($for) for="{{ $for }}" @endif>
                <span class="lp-campo-rotulo-txt">{{ $rotulo }}</span>
                @if ($obrigatorio)
                    <span class="lp-campo-req" aria-hidden="true">*</span>
                @endif
            </label>
        @endif
    @endif

    <div class="lp-campo-ctl">{{ $slot }}</div>

    @if ($inline)
        @if ($erro)
            {!! \Celke\Kole\Icones::svg('circle-alert', 'lp-campo-ic-err') !!}
            <span class="lp-sr" role="alert" id="{{ $msgId }}">{{ $erro }}</span>
        @elseif ($aviso)
            {!! \Celke\Kole\Icones::svg('triangle-alert', 'lp-campo-ic-aviso') !!}
            <span class="lp-sr" id="{{ $msgId }}">{{ $aviso }}</span>
        @elseif ($dica)
            <span class="lp-sr" id="{{ $msgId }}">{{ $dica }}</span>
        @endif
    @elseif ($erro)
        <span class="lp-campo-msg lp-campo-msg--err" role="alert" id="{{ $msgId }}">{{ $erro }}</span>
    @elseif ($aviso)
        <span class="lp-campo-msg lp-campo-msg--aviso" id="{{ $msgId }}">{!! \Celke\Kole\Icones::svg('triangle-alert') !!}<span>{{ $aviso }}</span></span>
    @elseif ($dica)
        <span class="lp-campo-msg lp-campo-msg--dica" id="{{ $msgId }}">{{ $dica }}</span>
    @endif
    {{ $depois ?? '' }}
</div>
