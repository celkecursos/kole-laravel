{{--
    Formulário de cadastro em página (igual ao Form do kole-react): cabeçalho,
    seções, menu lateral opcional e rodapé com Cancelar/Salvar. Já inclui o
    @csrf e o @method.

    <x-kole::form titulo="Editar usuário" icone="user" :action="route('users.update', $user)" metodo="put"
                  :voltar="route('users.index')" identidade="#{{ $user->id }}" trilha>
        <x-kole::form-secao legenda="Dados" icone="user">
            <x-kole::campo-texto nome="name" rotulo="Nome" :valor="$user->name" obrigatorio class="lp-col-2" />
        </x-kole::form-secao>
    </x-kole::form>

    `leitura`: campos desabilitados e sem Salvar. `arquivos`: envia upload
    (multipart). Slot `acoes`: botões extras antes de Cancelar/Salvar.
    `menu`: [['id', 'rotulo', 'icone', 'href', 'pendencias', 'desabilitado']] + `menuAtivo`.
--}}
@props([
    'titulo' => '',
    'icone' => null,
    'identidade' => null,
    'trilha' => false,
    'action' => null,
    'metodo' => 'post',
    'voltar' => null,
    'leitura' => false,
    'arquivos' => false,
    'rotuloSalvar' => 'Salvar',
    'acoesPadrao' => true,
    'posicaoAcoes' => 'secao',
    'menu' => [],
    'menuTitulo' => 'Formulários',
    'menuAtivo' => null,
    'pendencias' => null,
    'id' => null,
    'bag' => 'default',
])
@php
    $formId = $id ?? 'lp-form-'.\Illuminate\Support\Str::random(6);
    $metodo = strtoupper((string) $metodo);
    $metodoForm = $metodo === 'GET' ? 'GET' : 'POST';
    $voltar = $voltar ? \Celke\Kole\Url::link($voltar) : null;
    $erros = session('errors');
    $pendencias ??= $erros instanceof \Illuminate\Support\ViewErrorBag && $erros->getBag($bag)->any() ? $erros->getBag($bag)->count() : null;
    $temAcoesExtra = isset($acoes) && $acoes->isNotEmpty();
    $temAcoes = $acoesPadrao || $temAcoesExtra;
    $comMenu = ! empty($menu);
@endphp
@php
    $dadosRodape = ['pendencias' => $pendencias, 'acoes' => $acoes ?? null, 'acoesPadrao' => $acoesPadrao, 'voltar' => $voltar, 'leitura' => $leitura, 'rotuloSalvar' => $rotuloSalvar, 'formId' => $formId];
@endphp
<div {{ $attributes->class(['lp-form-pagina']) }}>
    <header class="lp-form-cab">
        @if ($voltar)
            <a class="lp-voltar" href="{{ $voltar }}" aria-label="Voltar" title="Voltar">{!! \Celke\Kole\Icones::svg('arrow-left') !!}</a>
        @endif
        @if ($icone)
            <span class="lp-form-cab-ic">{!! \Celke\Kole\Icones::svg($icone) !!}</span>
        @endif
        <div class="lp-form-titulos-col">
            <div class="lp-form-titulos">
                <h2 class="lp-form-titulo">{{ $titulo }}</h2>
                @if ($identidade)
                    <span class="lp-form-ident">{{ $identidade }}</span>
                @endif
            </div>
            @if ($trilha)
                <x-kole::trilha class="lp-form-trilha" :extras="is_array($trilha) ? $trilha : []" />
            @endif
        </div>
    </header>

    <div @class(['lp-form-corpo', 'sem-menu' => ! $comMenu])>
        @if ($comMenu)
            <aside class="lp-form-menu">
                <div class="lp-form-menu-cab"><h3 class="lp-form-menu-titulo">{{ $menuTitulo }}</h3></div>
                <nav class="lp-form-menu-nav" aria-label="{{ $menuTitulo }}">
                    @foreach ($menu as $item)
                        @php $on = ($item['id'] ?? null) === $menuAtivo; @endphp
                        @if (! empty($item['href']) && empty($item['desabilitado']))
                            <a @class(['lp-form-menu-item', 'is-on' => $on]) href="{{ \Celke\Kole\Url::link($item['href']) }}" @if ($on) aria-current="page" @endif>
                        @else
                            <button type="button" @class(['lp-form-menu-item', 'is-on' => $on]) @disabled(! empty($item['desabilitado'])) @if ($on) aria-current="page" @endif>
                        @endif
                            {!! \Celke\Kole\Icones::svg($item['icone'] ?? null) !!}
                            <span class="lp-form-menu-rot">{{ $item['rotulo'] ?? '' }}</span>
                            @if (! empty($item['pendencias']))
                                <span class="lp-form-pendchip">{{ (int) $item['pendencias'] }}</span>
                            @endif
                        @if (! empty($item['href']) && empty($item['desabilitado']))
                            </a>
                        @else
                            </button>
                        @endif
                    @endforeach
                </nav>
            </aside>
        @endif
        <div class="lp-form-col">
            <form id="{{ $formId }}" class="lp-form-secoes" method="{{ $metodoForm }}" @if ($action) action="{{ \Celke\Kole\Url::link($action) }}" @endif
                  @if ($arquivos) enctype="multipart/form-data" @endif novalidate>
                @if ($metodoForm === 'POST')
                    @csrf
                @endif
                @if (! in_array($metodo, ['GET', 'POST'], true))
                    @method($metodo)
                @endif
                @if ($leitura)
                    <fieldset class="lp-form-leitura" disabled>{{ $slot }}</fieldset>
                @else
                    {{ $slot }}
                @endif
            </form>
            @if ($temAcoes && $posicaoAcoes !== 'fixo')
                <div class="lp-fsec lp-form-acoes">@include('kole::partials.form-rodape', $dadosRodape)</div>
            @endif
        </div>
    </div>

    @if ($temAcoes && $posicaoAcoes === 'fixo')
        <footer class="lp-form-pe"><div class="lp-form-pe-col">@include('kole::partials.form-rodape', $dadosRodape)</div></footer>
    @endif
</div>
