{{--
    Tela de login (igual à TelaLogin do kole-react), enviando para a rota de
    login do app com CSRF. A senha nunca volta preenchida.

    <x-kole::pagina titulo="Entrar" :vite="['resources/css/app.css', 'resources/js/app.js']">
        <x-kole::tela-login :action="route('login')" :link-senha="route('password.request')" lembrar />
    </x-kole::pagina>

    `identificador`: email (padrão), usuario ou cpf — muda o rótulo e o campo
    (nome em `nomeUsuario`). `modelo="conteudo"` + `apresentacao` mostra o
    texto de apresentação ao lado. Slots: `acoes` (abaixo do botão), `rodape`.
--}}
@props([
    'action' => null,
    'titulo' => 'Acesse sua conta',
    'descricao' => null,
    'identificador' => 'email',
    'nomeUsuario' => null,
    'nomeSenha' => 'password',
    'lembrar' => false,
    'linkSenha' => null,
    'marca' => null,
    'modelo' => 'formulario',
    'apresentacao' => null,
    'ambiente' => null,
    'erro' => null,
])
@php
    $marca = app(\Celke\Kole\KoleManager::class)->marca(is_array($marca) ? $marca : null);
    $comConteudo = $modelo === 'conteudo' && is_array($apresentacao);
    $ambiente = $ambiente ?? config('kole.ambiente');
    $sevAmbiente = in_array($ambiente['severidade'] ?? 'err', ['ok', 'info', 'warn', 'err', 'neutral'], true) ? ($ambiente['severidade'] ?? 'err') : 'err';
    $campos = [
        'email' => ['nome' => 'email', 'rotulo' => 'E-mail', 'tipo' => 'email', 'icone' => null, 'placeholder' => 'voce@empresa.com.br', 'inputmode' => 'email'],
        'cpf' => ['nome' => 'cpf', 'rotulo' => 'CPF', 'tipo' => 'text', 'icone' => null, 'placeholder' => '000.000.000-00', 'inputmode' => 'numeric'],
        'usuario' => ['nome' => 'username', 'rotulo' => 'Usuário', 'tipo' => 'text', 'icone' => 'user', 'placeholder' => null, 'inputmode' => null],
    ];
    $campo = $campos[$identificador] ?? $campos['email'];
    $nomeUsuario ??= $campo['nome'];
@endphp
<div {{ $attributes->class(['lp-login', $comConteudo ? 'lp-login--conteudo' : 'lp-login--formulario']) }}>
    <div class="lp-login-fundo" aria-hidden="true">
        <span class="lp-login-mancha lp-login-mancha--1"></span>
        <span class="lp-login-mancha lp-login-mancha--2"></span>
        <span class="lp-login-grade"></span>
    </div>

    <header class="lp-login-cab">
        <div class="lp-login-marca">
            @if ($marca['logo'])
                <img src="{{ $marca['logo'] }}" alt="" class="lp-login-logo">
            @else
                <span class="lp-login-escudo" aria-hidden="true">{!! \Celke\Kole\Icones::svg('shield') !!}</span>
            @endif
            <div>
                <div class="lp-login-nome">{{ $marca['nome'] }}</div>
                @if ($marca['subtitulo'])
                    <div class="lp-login-sub">{{ $marca['subtitulo'] }}</div>
                @endif
            </div>
            @if (! empty($ambiente['rotulo']))
                <x-kole::status :rotulo="$ambiente['rotulo']" :severidade="$sevAmbiente" />
            @endif
        </div>
        <button type="button" class="lp-login-tema" data-lp-tema-alternar aria-label="Tema escuro" data-lp-dica="Tema escuro">
            {!! \Celke\Kole\Icones::svg('moon', 'lp-ic-tema-claro') !!}
            {!! \Celke\Kole\Icones::svg('sun', 'lp-ic-tema-escuro') !!}
        </button>
    </header>

    <main class="lp-login-main">
        @if ($comConteudo)
            <section class="lp-login-apres" aria-label="Sobre o sistema">
                @if (! empty($apresentacao['chamada']))
                    <p class="lp-login-chamada">{{ $apresentacao['chamada'] }}</p>
                @endif
                <h2 class="lp-login-apres-titulo">{{ $apresentacao['titulo'] ?? '' }}</h2>
                @if (! empty($apresentacao['descricao']))
                    <p class="lp-login-apres-desc">{{ $apresentacao['descricao'] }}</p>
                @endif
                @if (! empty($apresentacao['destaques']))
                    <ul class="lp-login-destaques">
                        @foreach ($apresentacao['destaques'] as $d)
                            <li><span class="lp-login-destaque-ic" aria-hidden="true">{!! \Celke\Kole\Icones::svg($d['icone'] ?? 'check') !!}</span>{{ $d['texto'] ?? '' }}</li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        <section class="lp-login-cartao density-cozy" aria-labelledby="lp-login-titulo">
            <div class="lp-login-cartao-cab">
                <span class="lp-login-filete" aria-hidden="true"></span>
                <h1 class="lp-login-titulo" id="lp-login-titulo">{{ $titulo }}</h1>
                @if ($descricao)
                    <p class="lp-login-desc">{{ $descricao }}</p>
                @endif
            </div>

            @if ($erro)
                <x-kole::alerta severidade="err" :mensagem="$erro" />
            @endif

            <form class="lp-login-form" method="POST" @if ($action) action="{{ \Celke\Kole\Url::link($action) }}" @endif novalidate>
                @csrf
                <x-kole::campo-texto :nome="$nomeUsuario" :rotulo="$campo['rotulo']" :tipo="$campo['tipo']" :icone="$campo['icone']"
                                     :placeholder="$campo['placeholder']" :inputmode="$campo['inputmode']"
                                     autocomplete="username" obrigatorio autofocus />
                <div class="lp-login-senha">
                    <x-kole::campo-senha :nome="$nomeSenha" rotulo="Senha" placeholder="••••••••" obrigatorio />
                    @if ($linkSenha)
                        <div class="lp-login-link-senha"><a href="{{ \Celke\Kole\Url::link($linkSenha) }}">Esqueceu a senha?</a></div>
                    @endif
                </div>
                @if ($lembrar)
                    <x-kole::campo-marcacao nome="remember" rotulo="Manter conectado" :desmarcado="null" />
                @endif
                <x-kole::botao type="submit" rotulo="Entrar" icone="log-in" bloco />
            </form>

            @isset($acoes)
                <div class="lp-login-acoes">{{ $acoes }}</div>
            @endisset
            @isset($rodape)
                <div class="lp-login-rodape">{{ $rodape }}</div>
            @endisset
        </section>
    </main>
</div>
<x-kole::toasts />
