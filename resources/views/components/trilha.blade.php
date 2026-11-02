{{--
    Trilha de navegação (breadcrumb). Sem `itens`, usa o caminho no menu
    registrado (Kole::menu): Início › seção › grupo › página. `extras` entra
    no fim (ex.: o registro aberto). Com um passo só, não aparece.

    <x-kole::trilha :extras="[['rotulo' => $pedido->numero]]" />
--}}
@props([
    'itens' => null,
    'extras' => [],
    'mostrarUnico' => false,
    'separador' => 'chevron',
    'icones' => 'inicio',
    'aparencia' => 'simples',
])
@php
    $itens = [...($itens ?? app(\Celke\Kole\KoleManager::class)->trilha()), ...$extras];
    $ultimo = count($itens) - 1;
    $pai = -1;
    for ($i = $ultimo - 1; $i >= 0; $i--) {
        if (! empty($itens[$i]['rota'])) {
            $pai = $i;
            break;
        }
    }
    $separadores = ['barra' => '/', 'duplo' => '»', 'til' => '~', 'ponto' => '•'];
    $aparencia = preg_match('/^[a-z-]+$/', (string) $aparencia) ? $aparencia : 'simples';
@endphp
@if ($itens && (count($itens) > 1 || $mostrarUnico))
    <nav {{ $attributes->class(['lp-trilha', "lp-trilha--{$aparencia}"]) }} aria-label="Trilha de navegação">
        <ol class="lp-trilha-lista">
            @foreach ($itens as $i => $it)
                @php $comIcone = ! empty($it['icone']) && ($icones === 'todos' || ($icones === 'inicio' && $i === 0)); @endphp
                <li @class(['lp-trilha-item', 'is-pai' => $i === $pai])>
                    @if ($i > 0)
                        <span class="lp-trilha-sep" aria-hidden="true">
                            @if ($separador === 'seta')
                                {!! \Celke\Kole\Icones::svg('arrow-right') !!}
                            @elseif (isset($separadores[$separador]))
                                {{ $separadores[$separador] }}
                            @else
                                {!! \Celke\Kole\Icones::svg('chevron-right') !!}
                            @endif
                        </span>
                    @endif
                    @if ($i === $ultimo)
                        <span class="lp-trilha-atual" aria-current="page" title="{{ $it['rotulo'] }}">
                            @if ($comIcone){!! \Celke\Kole\Icones::svg($it['icone'], 'lp-trilha-ic') !!}@endif
                            <span class="lp-trilha-rot">{{ $it['rotulo'] }}</span>
                        </span>
                    @elseif (! empty($it['rota']))
                        <a class="lp-trilha-link" href="{{ \Celke\Kole\Url::link($it['rota']) }}">
                            {!! \Celke\Kole\Icones::svg('chevron-left', 'lp-trilha-voltar') !!}
                            @if ($comIcone){!! \Celke\Kole\Icones::svg($it['icone'], 'lp-trilha-ic') !!}@endif
                            <span class="lp-trilha-rot">{{ $it['rotulo'] }}</span>
                        </a>
                    @else
                        <span class="lp-trilha-grupo" title="{{ $it['rotulo'] }}">
                            @if ($comIcone){!! \Celke\Kole\Icones::svg($it['icone'], 'lp-trilha-ic') !!}@endif
                            <span class="lp-trilha-rot">{{ $it['rotulo'] }}</span>
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
