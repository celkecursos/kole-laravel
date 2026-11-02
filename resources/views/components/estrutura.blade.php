{{--
    Moldura do app autenticado (igual à Estrutura do kole-react): sidebar
    recolhível com submenu, topbar com busca do menu, densidade, tema,
    notificações e perfil. Abaixo de 64rem a sidebar vira sobreposição;
    abaixo de 48rem, gaveta com hambúrguer.

    Sem props, usa o que foi registrado com Kole::menu(), Kole::usuario() e
    Kole::menuUsuario(), e a marca de config('kole.marca').

    Slots: o conteúdo da página, `rodape`, `rodapeSidebar`, `complementosTopbar`.
--}}
@props([
    'marca' => null,
    'nav' => null,
    'rotaAtual' => null,
    'usuario' => null,
    'menuUsuario' => null,
    'notificacoes' => null,
    'menuDesenvolvimento' => [],
    'ambiente' => null,
    'versao' => null,
    'busca' => true,
    'placeholderBusca' => 'Buscar no sistema…',
    // URL da busca global (GET ?q=). Sem ela, a busca só filtra o menu.
    'acaoBusca' => null,
    'nomeBusca' => 'q',
    // controles de tema e densidade na topbar
    'preferencias' => true,
])
@php
    $kole = app(\Celke\Kole\KoleManager::class);
    $marca = $kole->marca(is_array($marca) ? $marca : null);
    $menu = $nav instanceof \Celke\Kole\Navegacao\Menu ? $nav : $kole->menuResolvido($rotaAtual, $nav);
    $usuario = $usuario === false ? null : ($usuario ?? $kole->usuarioAtual());
    $menuUsuario = $menuUsuario ?? $kole->itensMenuUsuario();
    $notificacoes = $notificacoes ?? $kole->listaNotificacoes();
    $ambiente = $ambiente ?? config('kole.ambiente');
    $versao = $versao ?? config('kole.versao');
    $naoLidas = $notificacoes ? count(array_filter($notificacoes, fn ($n) => ! empty($n['naoLida']))) : 0;
    $temDev = ! empty($menuDesenvolvimento);
    $idConteudo = 'lp-conteudo';
    $densidades = [
        'compacta' => ['Compacta', 'minus'],
        'confortavel' => ['Confortável', 'equal'],
        'espacosa' => ['Espaçosa', 'menu'],
    ];
    $foto = $usuario ? \Celke\Kole\Url::imagem($usuario['foto'] ?? null) : null;
    $sevAmbiente = in_array($ambiente['severidade'] ?? 'warn', ['warn', 'err', 'info', 'neutral'], true) ? ($ambiente['severidade'] ?? 'warn') : 'warn';
@endphp
<div class="lp-estrutura">
    <div class="lp-layout lp-sidebar-expanded" data-lp-estrutura>
        {{ \Celke\Kole\Scripts::estrutura() }}
        <a class="lp-skip-link" href="#{{ $idConteudo }}" data-lp-pular>Pular para o conteúdo</a>
        <div class="lp-sidebar-backdrop" aria-hidden="true"></div>

        {{-- ===== SIDEBAR ===== --}}
        <aside class="lp-sidebar">
            @if (! empty($ambiente['rotulo']))
                <div class="lp-amb" data-sev="{{ $sevAmbiente }}" title="{{ $ambiente['rotulo'] }}">
                    <span class="lp-sr">Ambiente:</span>
                    <span class="lp-amb-completo">{{ $ambiente['rotulo'] }}</span>
                    <span class="lp-amb-sigla" aria-hidden="true">{{ $ambiente['sigla'] ?? mb_substr($ambiente['rotulo'], 0, 3) }}</span>
                </div>
            @endif
            <div class="lp-sidebar-head">
                <a class="lp-brand-logo" href="{{ $marca['href'] }}" aria-label="{{ $marca['nome'] }}">
                    @if ($marca['logo'])
                        <img class="lp-brand-img" src="{{ $marca['logo'] }}" alt="">
                    @else
                        {!! \Celke\Kole\Icones::svg('shield') !!}
                    @endif
                </a>
                <span class="lp-brand-name">
                    <b>{{ $marca['nome'] }}</b>
                    @if ($marca['subtitulo'])
                        <span>{{ $marca['subtitulo'] }}</span>
                    @endif
                </span>
                <button type="button" class="lp-ham" data-lp-sidebar-alternar aria-label="Recolher menu" aria-expanded="true" data-lp-dica="Recolher menu">
                    {!! \Celke\Kole\Icones::svg('chevrons-left') !!}
                </button>
            </div>

            <div class="lp-sidebar-divline"></div>

            <nav class="lp-sidebar-nav" aria-label="Menu principal">
                @foreach ($menu->secoes() as $si => $secao)
                    @if ($secao['rotulo'])
                        <div class="lp-sidebar-grp">
                            <span>{{ $secao['rotulo'] }}</span>
                            <span class="lp-sidebar-grp-ln"></span>
                        </div>
                    @endif
                    <div class="lp-sidebar-items">
                        @foreach ($secao['itens'] as $ii => $item)
                            @if (! $item['filhos'])
                                @include('kole::partials.nav-link', ['item' => $item, 'nivel' => 'it'])
                            @else
                                <div @class(['lp-nav-group', 'lp-grupo-aberto' => $item['temAtivo'], 'lp-has-active' => $item['temAtivo']])>
                                    <button type="button" @class(['lp-nav-it', 'lp-nav-parent', 'lp-is-disabled' => $item['desabilitado']])
                                            @disabled($item['desabilitado'])
                                            data-lp-grupo="lp-g-{{ $si }}-{{ $ii }}"
                                            data-lp-rotulo="{{ $item['rotulo'] }}" data-lp-dica-posicao="direita" data-lp-dica-atraso="150"
                                            aria-expanded="{{ $item['temAtivo'] ? 'true' : 'false' }}">
                                        <span class="lp-nav-tile">{!! \Celke\Kole\Icones::svg($item['icone'] ?? 'folder') !!}</span>
                                        <span class="lp-nav-tx">{{ $item['rotulo'] }}</span>
                                        {!! \Celke\Kole\Icones::svg('chevron-down', 'lp-nav-ch lp-nav-ch--gira lp-nav-ch--abaixo') !!}
                                        {!! \Celke\Kole\Icones::svg('chevron-right', 'lp-nav-ch lp-nav-ch--lado') !!}
                                    </button>
                                    <div class="lp-nav-filhos" role="group" aria-label="{{ $item['rotulo'] }}">
                                        @include('kole::partials.nav-filhos', ['itens' => $item['filhos']])
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </nav>

            @if (isset($rodapeSidebar) || $versao)
                <div class="lp-sidebar-foot">
                    <div class="lp-sidebar-divline"></div>
                    @isset($rodapeSidebar)
                        <div class="lp-sidebar-rodape">{{ $rodapeSidebar }}</div>
                    @endisset
                    @if ($versao)
                        <span class="lp-versao"><span class="lp-sr">Versão do sistema:</span>{{ $versao }}</span>
                    @endif
                </div>
            @endif
        </aside>

        {{-- ===== PAINÉIS DE SUBMENU (sidebar recolhida) ===== --}}
        @foreach ($menu->secoes() as $si => $secao)
            @foreach ($secao['itens'] as $ii => $item)
                @if ($item['filhos'])
                    <div class="lp-sidebar-aside lp-aside--flutuante" data-lp-aside="lp-g-{{ $si }}-{{ $ii }}" role="region" aria-label="Submenu {{ $item['rotulo'] }}" hidden>
                        <div class="lp-aside-head">
                            <span class="lp-aside-ic">{!! \Celke\Kole\Icones::svg($item['icone'] ?? 'folder') !!}</span>
                            <span class="lp-aside-ttl">{{ $item['rotulo'] }}</span>
                            <button type="button" class="lp-aside-x" aria-label="Fechar submenu" title="Fechar" data-lp-aside-fechar>
                                {!! \Celke\Kole\Icones::svg('x') !!}
                            </button>
                        </div>
                        <div class="lp-aside-corpo">
                            @include('kole::partials.nav-filhos', ['itens' => $item['filhos']])
                        </div>
                    </div>
                @endif
            @endforeach
        @endforeach

        {{-- ===== MAIN ===== --}}
        <div class="lp-main">
            <header class="lp-topbar">
                <button type="button" class="lp-tb-icon lp-so-movel" data-lp-sidebar-alternar aria-label="Abrir menu" aria-expanded="false">
                    {!! \Celke\Kole\Icones::svg('menu') !!}
                </button>
                <span class="lp-tb-system">
                    <b>{{ $marca['nome'] }}</b>
                    @if ($marca['subtitulo'])
                        <span>{{ $marca['subtitulo'] }}</span>
                    @endif
                </span>

                @if ($busca)
                    @include('kole::partials.busca', ['menu' => $menu, 'placeholder' => $placeholderBusca, 'acao' => $acaoBusca, 'nome' => $nomeBusca])
                @endif

                <div class="lp-tb-right">
                    @isset($complementosTopbar)
                        <span class="lp-nao-movel">{{ $complementosTopbar }}</span>
                    @endisset

                    @if ($preferencias)
                        <div class="lp-tb-menu-wrap lp-nao-movel" data-lp-menu>
                            <button type="button" class="lp-tb-icon" data-lp-menu-botao data-lp-densidade-gatilho aria-expanded="false" aria-label="Densidade: Confortável" data-lp-dica="Densidade: Confortável">
                                @foreach ($densidades as $valor => [$rotulo, $icone])
                                    <span data-lp-densidade-ic="{{ $valor }}" @if ($valor !== 'confortavel') hidden @endif>{!! \Celke\Kole\Icones::svg($icone) !!}</span>
                                @endforeach
                            </button>
                            <div class="lp-tb-menu" role="group" aria-label="Densidade" data-lp-menu-painel hidden>
                                <div class="lp-tb-menu-ttl">Densidade</div>
                                @include('kole::partials.densidades', ['densidades' => $densidades])
                            </div>
                        </div>
                    @endif

                    @if ($temDev)
                        <div class="lp-tb-menu-wrap lp-nao-movel" data-lp-menu>
                            <button type="button" class="lp-tb-icon" data-lp-menu-botao aria-expanded="false" aria-label="Desenvolvimento" data-lp-dica="Desenvolvimento">
                                {!! \Celke\Kole\Icones::svg('code') !!}
                            </button>
                            <div class="lp-tb-menu" role="group" aria-label="Desenvolvimento" data-lp-menu-painel hidden>
                                @foreach ($menuDesenvolvimento as $item)
                                    @include('kole::partials.item-menu', ['item' => $item])
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($preferencias)
                        <button type="button" class="lp-tb-icon lp-nao-movel" data-lp-tema-alternar aria-label="Tema escuro" data-lp-dica="Tema escuro">
                            {!! \Celke\Kole\Icones::svg('moon', 'lp-ic-tema-claro') !!}
                            {!! \Celke\Kole\Icones::svg('sun', 'lp-ic-tema-escuro') !!}
                        </button>
                    @endif

                    @if ($notificacoes !== null)
                        <div class="lp-tb-menu-wrap" data-lp-menu>
                            <button type="button" class="lp-tb-icon lp-tb-bell" data-lp-menu-botao aria-expanded="false" data-lp-dica="Notificações"
                                    aria-label="{{ $naoLidas ? "Notificações: {$naoLidas} não lida(s)" : 'Notificações' }}">
                                {!! \Celke\Kole\Icones::svg('bell') !!}
                                @if ($naoLidas)
                                    <span class="lp-bell-dot" aria-hidden="true"></span>
                                @endif
                            </button>
                            <div class="lp-tb-menu lp-tb-menu-notif" role="group" aria-label="Notificações" data-lp-menu-painel hidden>
                                <div class="lp-tb-menu-ttl">
                                    <span>Notificações</span>
                                    @if ($naoLidas)
                                        <span class="lp-notif-count">{{ $naoLidas }} não lida(s)</span>
                                    @endif
                                </div>
                                @forelse ($notificacoes as $n)
                                    <a @class(['lp-tb-menu-item', 'lp-notif-item', 'lp-unread' => ! empty($n['naoLida'])]) href="{{ \Celke\Kole\Url::link($n['href'] ?? null) }}">
                                        <span class="lp-notif-ic">{!! \Celke\Kole\Icones::svg($n['icone'] ?? 'bell') !!}</span>
                                        <span class="lp-notif-tx">
                                            <span class="lp-notif-ttl">{{ $n['titulo'] ?? '' }}</span>
                                            @if (! empty($n['descricao']))
                                                <span class="lp-notif-desc">{{ $n['descricao'] }}</span>
                                            @endif
                                            @if (! empty($n['tempo']))
                                                <span class="lp-notif-time">{{ $n['tempo'] }}</span>
                                            @endif
                                        </span>
                                        @if (! empty($n['naoLida']))
                                            <span class="lp-notif-dot" aria-hidden="true"></span>
                                        @endif
                                    </a>
                                @empty
                                    <p class="lp-notif-empty">{!! \Celke\Kole\Icones::svg('circle-check') !!} Tudo em dia — sem notificações.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    @if ($usuario)
                        @php
                            $avatar = view('kole::partials.avatar-topo', ['usuario' => $usuario, 'foto' => $foto])->render();
                            $cabecalho = view('kole::partials.cabecalho-usuario', ['usuario' => $usuario, 'avatar' => $avatar])->render();
                        @endphp
                        {{-- tela larga: perfil com nome e menu do usuário --}}
                        <span class="lp-tb-divider lp-nao-movel"></span>
                        <div class="lp-tb-menu-wrap lp-nao-movel" @if ($menuUsuario) data-lp-menu @endif>
                            <button type="button" @class(['lp-profile', 'lp-no-menu' => ! $menuUsuario])
                                    @if ($menuUsuario) data-lp-menu-botao aria-expanded="false" @endif
                                    aria-label="Usuário: {{ $usuario['nome'] ?? '' }}">
                                {!! $avatar !!}
                                <div class="lp-profile-info">
                                    <div class="lp-profile-name">{{ $usuario['nome'] ?? '' }}</div>
                                    @if (! empty($usuario['cargo']))
                                        <div class="lp-profile-role">{{ $usuario['cargo'] }}</div>
                                    @endif
                                </div>
                                @if ($menuUsuario)
                                    {!! \Celke\Kole\Icones::svg('chevron-down', 'lp-profile-caret') !!}
                                @endif
                            </button>
                            @if ($menuUsuario)
                                <div class="lp-tb-menu lp-tb-menu-user" role="group" aria-label="Menu do usuário" data-lp-menu-painel hidden>
                                    {!! $cabecalho !!}
                                    @foreach ($menuUsuario as $item)
                                        @include('kole::partials.item-menu', ['item' => $item])
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- celular: avatar abre conta + preferências --}}
                        <div class="lp-tb-menu-wrap lp-so-movel" data-lp-menu>
                            <button type="button" class="lp-profile" data-lp-menu-botao aria-expanded="false" aria-label="Conta e preferências: {{ $usuario['nome'] ?? '' }}">
                                {!! $avatar !!}
                            </button>
                            <div class="lp-tb-menu lp-tb-menu-compact" role="group" aria-label="Conta e preferências" data-lp-menu-painel hidden>
                                {!! $cabecalho !!}
                                @if ($acaoBusca)
                                    <form class="lp-cm-search" role="search" method="GET" action="{{ \Celke\Kole\Url::link($acaoBusca) }}">
                                        {!! \Celke\Kole\Icones::svg('search') !!}
                                        <input type="search" name="{{ $nomeBusca }}" class="lp-cm-search-input" placeholder="{{ $placeholderBusca }}" aria-label="Busca global">
                                    </form>
                                @endif
                                @if ($preferencias)
                                    <div class="lp-tb-menu-ttl">Aparência</div>
                                    <button type="button" class="lp-tb-menu-item" data-lp-tema-alternar aria-label="Tema escuro">
                                        {!! \Celke\Kole\Icones::svg('moon', 'lp-ic-tema-claro') !!}
                                        {!! \Celke\Kole\Icones::svg('sun', 'lp-ic-tema-escuro') !!}
                                        <span data-lp-tema-rotulo>Tema escuro</span>
                                    </button>
                                @endif
                                @if ($temDev)
                                    <div class="lp-tb-menu-ttl">Desenvolvimento</div>
                                    @foreach ($menuDesenvolvimento as $item)
                                        @include('kole::partials.item-menu', ['item' => $item])
                                    @endforeach
                                @endif
                                @if ($preferencias)
                                    <div class="lp-tb-menu-ttl">Densidade</div>
                                    @include('kole::partials.densidades', ['densidades' => $densidades])
                                @endif
                                @if ($menuUsuario)
                                    <div class="lp-tb-menu-ln" aria-hidden="true"></div>
                                    @foreach ($menuUsuario as $item)
                                        @include('kole::partials.item-menu', ['item' => $item])
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            <main class="lp-content" id="{{ $idConteudo }}" tabindex="-1">
                <div class="lp-content-inner">
                    {{ $slot }}
                </div>
            </main>
            @isset($rodape)
                <footer class="lp-rodape">{{ $rodape }}</footer>
            @endisset
        </div>
    </div>
</div>
<x-kole::toasts />
<x-kole::confirmacao />
