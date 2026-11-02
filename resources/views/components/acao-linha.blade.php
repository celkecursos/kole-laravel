{{--
    Ação só com ícone na linha da tabela (Editar, Remover…). Com `href` vira link;
    com `metodo` (delete, post…) vira um <form> com CSRF. `confirmar` pede confirmação.

    <x-kole::acao-linha icone="pencil" rotulo="Editar" href="{{ route('users.edit', $user) }}" />
    <x-kole::acao-linha icone="trash-2" rotulo="Remover" severidade="err" metodo="delete"
        href="{{ route('users.destroy', $user) }}" confirmar="O usuário será removido." />
--}}
@props([
    'icone' => null,
    'rotulo' => '',
    'severidade' => 'neutra',
    'href' => null,
    'metodo' => null,
    'confirmar' => null,
    'carregando' => false,
])
@php
    $severidade = in_array($severidade, ['neutra', 'pri', 'ok', 'warn', 'err', 'info', 'destaque'], true) ? $severidade : 'neutra';
    $classes = ['lp-acao', "lp-acao--{$severidade}" => $severidade !== 'neutra'];
    $metodo = $metodo ? strtoupper($metodo) : null;
    $icone = $carregando ? \Celke\Kole\Icones::svg('loader-circle', '', true) : \Celke\Kole\Icones::svg($icone);
    $confirmacao = $confirmar ? ['data-lp-confirmar' => $confirmar, 'data-lp-confirmar-titulo' => $severidade === 'err' ? 'Remover registro?' : 'Confirmar?', 'data-lp-confirmar-rotulo' => $rotulo, 'data-lp-confirmar-severidade' => $severidade === 'neutra' ? 'pri' : $severidade] : [];
@endphp
@if ($metodo && $metodo !== 'GET' && $href)
    <form class="lp-form-inline" method="POST" action="{{ \Celke\Kole\Url::link($href) }}" @foreach ($confirmacao as $k => $v) {{ $k }}="{{ $v }}" @endforeach>
        @csrf
        @if ($metodo !== 'POST')
            @method($metodo)
        @endif
        <button {{ $attributes->class($classes)->merge(['type' => 'submit', 'aria-label' => $rotulo, 'data-lp-dica' => $rotulo]) }} @disabled($carregando)>{!! $icone !!}</button>
    </form>
@elseif ($href)
    <a {{ $attributes->class($classes)->merge(['href' => \Celke\Kole\Url::link($href), 'aria-label' => $rotulo, 'data-lp-dica' => $rotulo, ...$confirmacao]) }}>{!! $icone !!}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'button', 'aria-label' => $rotulo, 'data-lp-dica' => $rotulo, ...$confirmacao]) }} @disabled($carregando)>{!! $icone !!}</button>
@endif
