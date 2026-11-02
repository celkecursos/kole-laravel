{{--
    Título da página com trilha e ações.

    <x-kole::cabecalho-pagina titulo="Usuários" icone="users" trilha>
        <x-slot:acoes><x-kole::botao href="{{ route('users.create') }}" icone="plus" rotulo="Novo" /></x-slot:acoes>
        Texto descritivo opcional.
    </x-kole::cabecalho-pagina>

    `trilha`: true = caminho automático do menu; lista = automático + estes passos no fim.
--}}
@props(['titulo' => '', 'icone' => null, 'categoria' => null, 'trilha' => false])
<header {{ $attributes->class(['lp-cab']) }}>
    <div class="lp-cab-topo">
        @if ($icone)
            <span class="lp-cab-tile">{!! \Celke\Kole\Icones::svg($icone) !!}</span>
        @endif
        <div class="lp-cab-titulos">
            @if ($categoria)
                <p class="lp-cab-categoria">{{ $categoria }}</p>
            @endif
            <h1 class="lp-cab-titulo">{{ $titulo }}</h1>
            @if ($trilha)
                <x-kole::trilha class="lp-cab-trilha" :extras="is_array($trilha) ? $trilha : []" />
            @endif
        </div>
        @isset($acoes)
            <div class="lp-cab-acoes">{{ $acoes }}</div>
        @endisset
    </div>
    @if ($slot->isNotEmpty())
        <div class="lp-cab-descricao">{{ $slot }}</div>
    @endif
</header>
