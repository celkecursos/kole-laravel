{{-- Texto longo. Com `maxlength`, mostra o contador (atualizado pelo kole.js). --}}
@props([
    'nome' => null,
    'rotulo' => null,
    'valor' => null,
    'id' => null,
    'dica' => null,
    'erro' => null,
    'aviso' => null,
    'obrigatorio' => false,
    'linhas' => 3,
    'contador' => true,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Campo::id($id, $nome);
    $msgId = $id.'-msg';
    $erro ??= \Celke\Kole\Campo::erro($nome, $bag);
    $valorFinal = (string) \Celke\Kole\Campo::valor($nome, $valor);
    $max = (int) $attributes->get('maxlength');
    $comContador = $contador && $max > 0;
    $tamanho = mb_strlen($valorFinal);
    $pct = $max ? $tamanho / $max : 0;
    $textarea = $attributes->except(['class'])->class(['lp-input', 'lp-ta--contador' => $comContador])->merge([
        'id' => $id,
        'name' => \Celke\Kole\Campo::atributoNome($nome),
        'rows' => (int) $linhas,
        'required' => $obrigatorio,
        'aria-required' => $obrigatorio ? 'true' : null,
        'aria-invalid' => $erro ? 'true' : null,
        'aria-describedby' => ($erro || $aviso || $dica) ? $msgId : null,
        'data-lp-contador' => $comContador,
    ]);
@endphp
<x-kole::campo :rotulo="$rotulo" :for="$id" :msg-id="$msgId" :dica="$dica" :erro="$erro" :aviso="$aviso"
               :obrigatorio="$obrigatorio" :class="$attributes->get('class')">
    <div class="lp-ta">
        <textarea {{ $textarea }}>{{ $valorFinal }}</textarea>
        @if ($comContador)
            <span @class(['lp-ta-contador', 'is-err' => $pct >= 1, 'is-warn' => $pct >= 0.9 && $pct < 1]) aria-hidden="true">{{ $tamanho }}/{{ $max }}</span>
        @endif
    </div>
</x-kole::campo>
