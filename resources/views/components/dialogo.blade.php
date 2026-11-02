{{--
    Diálogo modal. Abre com qualquer elemento [data-lp-abrir="id"] (ou
    Kole.abrirDialogo('id')); fecha no ×, no Esc, na máscara e em [data-lp-fechar].
    Prende o foco e devolve a quem abriu.

    <x-kole::botao rotulo="Novo" data-lp-abrir="novo-usuario" />
    <x-kole::dialogo id="novo-usuario" titulo="Novo usuário" icone="user-plus" :aberto="$errors->any()">
        <form id="form-novo" method="POST" action="{{ route('users.store') }}">@csrf …</form>
        <x-slot:rodape>
            <x-kole::botao rotulo="Cancelar" severidade="secundario" data-lp-fechar />
            <x-kole::botao type="submit" form="form-novo" rotulo="Salvar" icone="save" />
        </x-slot:rodape>
    </x-kole::dialogo>

    `aberto`: já abre ao carregar (ex.: voltou do servidor com erro de validação).
--}}
@props([
    'id',
    'titulo' => '',
    'subtitulo' => null,
    'icone' => null,
    'tamanho' => 'medio',
    'aparencia' => 'central',
    'posicao' => 'centro',
    'dispensavel' => true,
    'aberto' => false,
])
@php
    $tituloId = $id.'-titulo';
    $lateral = $aparencia === 'lateral';
    $tamanho = in_array($tamanho, ['pequeno', 'medio', 'grande', 'full'], true) ? $tamanho : 'medio';
@endphp
<div id="{{ $id }}" @class(['lp-sobre', 'lp-sobre--lateral' => $lateral, 'lp-sobre--topo' => ! $lateral && $posicao === 'topo'])
     data-lp-dispensavel="{{ $dispensavel ? 'true' : 'false' }}" @if ($aberto) data-lp-aberto @endif hidden>
    <div {{ $attributes->class(['lp-dlg', 'lp-dlg--'.($lateral && $tamanho === 'full' ? 'grande' : $tamanho), 'lp-dlg--lateral' => $lateral]) }}
         role="dialog" aria-modal="true" aria-labelledby="{{ $tituloId }}" tabindex="-1">
        <div class="lp-dlg-cab">
            @if ($icone)
                <span class="lp-dlg-ic">{!! \Celke\Kole\Icones::svg($icone) !!}</span>
            @endif
            <div class="lp-dlg-titulos">
                <span class="lp-dlg-titulo" id="{{ $tituloId }}">{{ $titulo }}</span>
                @if ($subtitulo)
                    <span class="lp-dlg-sub">{{ $subtitulo }}</span>
                @endif
            </div>
            <button type="button" class="lp-dlg-fechar" aria-label="Fechar" title="Fechar" data-lp-fechar>{!! \Celke\Kole\Icones::svg('x') !!}</button>
        </div>
        <div class="lp-dlg-corpo">{{ $slot }}</div>
        @isset($rodape)
            <div class="lp-dlg-rodape">{{ $rodape }}</div>
        @endisset
    </div>
</div>
