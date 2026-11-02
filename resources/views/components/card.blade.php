{{--
    <x-kole::card titulo="Resumo" subtitulo="Últimos 30 dias">
        <x-slot:ferramentas><x-kole::botao icone="refresh-cw" aparencia="texto" dica="Atualizar" /></x-slot:ferramentas>
        …
        <x-slot:rodape>…</x-slot:rodape>
    </x-kole::card>
--}}
@props([
    'titulo' => null,
    'subtitulo' => null,
    'cor' => null,
    'borda' => null,
    'alinhamento' => null,
    'corpoSemEspaco' => false,
])
@php
    $cores = ['pri', 'destaque', 'ok', 'info', 'warn', 'err', 'neutral'];
    $cor = in_array($cor, $cores, true) ? $cor : null;
    $borda = in_array($borda, $cores, true) ? $borda : null;
    $temFerramentas = isset($ferramentas) && $ferramentas->isNotEmpty();
@endphp
<div {{ $attributes->class([
        'lp-card',
        'lp-card--cor' => $cor,
        'lp-card--borda' => $borda,
        "lp-card--{$alinhamento}" => in_array($alinhamento, ['centro', 'direita'], true),
    ]) }} @if ($cor ?? $borda) data-cor="{{ $cor ?? $borda }}" @endif>
    @if ($titulo || $subtitulo || $temFerramentas)
        <div class="lp-card-cab">
            <div class="lp-card-titulos">
                @if ($titulo)
                    <div class="lp-card-titulo">{{ $titulo }}</div>
                @endif
                @if ($subtitulo)
                    <div class="lp-card-subtitulo">{{ $subtitulo }}</div>
                @endif
            </div>
            @if ($temFerramentas)
                <div class="lp-card-ferramentas">{{ $ferramentas }}</div>
            @endif
        </div>
    @endif
    <div @class(['lp-card-corpo', 'lp-card-corpo--sem-espaco' => $corpoSemEspaco])>{{ $slot }}</div>
    @isset($rodape)
        <div class="lp-card-rodape">{{ $rodape }}</div>
    @endisset
</div>
