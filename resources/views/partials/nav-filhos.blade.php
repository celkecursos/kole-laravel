{{-- Filhos de um grupo do menu (qualquer profundidade). $itens --}}
@foreach ($itens as $filho)
    @if (! $filho['filhos'])
        @include('kole::partials.nav-link', ['item' => $filho, 'nivel' => 'sub'])
    @else
        <div @class(['lp-nav-sub-grp', 'lp-sub-open' => $filho['temAtivo'], 'lp-has-active' => $filho['temAtivo']])>
            <button type="button" @class(['lp-nav-sub', 'lp-nav-sub-parent', 'lp-is-disabled' => $filho['desabilitado']])
                    @disabled($filho['desabilitado']) aria-expanded="{{ $filho['temAtivo'] ? 'true' : 'false' }}">
                <span class="lp-nav-sub-ic">{!! \Celke\Kole\Icones::svg($filho['icone'] ?? 'folder') !!}</span>
                <span class="lp-nav-sub-tx">{{ $filho['rotulo'] }}</span>
                {!! \Celke\Kole\Icones::svg('chevron-down', 'lp-nav-ch lp-nav-ch--gira') !!}
            </button>
            <div class="lp-nav-sub-netos" role="group" aria-label="{{ $filho['rotulo'] }}">
                @include('kole::partials.nav-filhos', ['itens' => $filho['filhos']])
            </div>
        </div>
    @endif
@endforeach
