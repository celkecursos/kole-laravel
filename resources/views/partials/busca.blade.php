{{--
    Busca da topbar: filtra o menu (no navegador) e, com `acao`, faz a busca
    global (GET ?{nome}=termo) ao dar Enter sem item escolhido.
--}}
@php $tag = $acao ? 'form' : 'div'; @endphp
<{{ $tag }} class="lp-busca lp-nao-movel" data-lp-busca data-lp-atalho
    @if ($acao) method="GET" action="{{ \Celke\Kole\Url::link($acao) }}" @endif>
    <div class="lp-pb" role="search">
        {!! \Celke\Kole\Icones::svg('search', 'lp-pb-ic') !!}
        <input type="search" class="lp-pb-input" role="combobox" autocomplete="off" aria-expanded="false" aria-autocomplete="list"
               aria-label="{{ $placeholder }}" placeholder="{{ $placeholder }}"
               @if ($acao) name="{{ $nome }}" value="{{ request()->query($nome) }}" @endif>
        <kbd class="lp-pb-kbd" aria-hidden="true">Ctrl K</kbd>
    </div>
    <span class="lp-sr" role="status" aria-live="polite" data-lp-busca-status></span>
    <div class="lp-pb-painel" hidden>
        <div class="lp-pb-menu" data-lp-busca-resultados></div>
    </div>
    <template data-lp-busca-vazio>
        <p class="lp-pb-hint">Digite para pesquisar — <kbd class="lp-pb-kbd">Esc</kbd> limpa.</p>
    </template>
    <template data-lp-busca-itens>
        @foreach ($menu->folhas() as $folha)
            <a class="lp-pb-item" href="{{ $folha['rota'] }}" data-lp-texto="{{ $folha['rotulo'].' '.$folha['trilha'] }}">
                {!! \Celke\Kole\Icones::svg($folha['icone'] ?? 'chevron-right') !!}
                <span>{{ $folha['rotulo'] }}</span>
                @if ($folha['trilha'] !== '')
                    <span class="lp-pb-trilha">{{ $folha['trilha'] }}</span>
                @endif
            </a>
        @endforeach
    </template>
</{{ $tag }}>
