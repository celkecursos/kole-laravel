{{--
    Select nativo com a moldura do CampoSelect do kole-react.

    <x-kole::campo-select nome="status_id" rotulo="Situação" :opcoes="$status->pluck('name', 'id')" :valor="$user->status_id" />

    `opcoes`: [valor => rótulo] (array ou Collection) ou lista de
    ['valor' => …, 'rotulo' => …, 'desabilitada' => bool]. `placeholder`
    vira a primeira opção vazia (padrão: "Selecione…"; `false` tira).
    `multiplo`: envia nome[] e aceita lista no valor.
--}}
@props([
    'nome' => null,
    'rotulo' => null,
    'opcoes' => [],
    'valor' => null,
    'placeholder' => 'Selecione…',
    'multiplo' => false,
    'id' => null,
    'dica' => null,
    'erro' => null,
    'aviso' => null,
    'obrigatorio' => false,
    'variante' => 'campo',
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Campo::id($id, $nome);
    $msgId = $id.'-msg';
    $erro ??= \Celke\Kole\Campo::erro($nome, $bag);
    $atual = \Celke\Kole\Campo::valor($nome, $valor);
    $selecionados = array_map('strval', array_filter(\Illuminate\Support\Arr::wrap($atual instanceof \Illuminate\Support\Collection ? $atual->all() : $atual), fn ($v) => $v !== null && is_scalar($v)));
    $lista = [];
    foreach ($opcoes instanceof \Illuminate\Support\Collection ? $opcoes->all() : (array) $opcoes as $chave => $op) {
        $lista[] = is_array($op)
            ? ['valor' => (string) ($op['valor'] ?? ''), 'rotulo' => (string) ($op['rotulo'] ?? ''), 'desabilitada' => ! empty($op['desabilitada'])]
            : ['valor' => (string) $chave, 'rotulo' => (string) $op, 'desabilitada' => false];
    }
    $inline = $variante === 'inline';
    $desabilitado = (bool) $attributes->get('disabled');
    $nomeAtributo = \Celke\Kole\Campo::atributoNome($nome);
    $select = $attributes->except(['class'])->class(['lp-input', 'lp-input--bare', 'lp-sel-nativo'])->merge([
        'id' => $id,
        'name' => $nomeAtributo && $multiplo ? $nomeAtributo.'[]' : $nomeAtributo,
        'multiple' => $multiplo,
        'required' => $obrigatorio,
        'aria-required' => $obrigatorio ? 'true' : null,
        'aria-invalid' => $erro ? 'true' : null,
        'aria-describedby' => ($erro || $aviso || $dica) ? $msgId : null,
    ]);
@endphp
<x-kole::campo :rotulo="$rotulo" :for="$id" :msg-id="$msgId" :dica="$dica" :erro="$erro" :aviso="$aviso"
               :obrigatorio="$obrigatorio" :variante="$variante" :class="$attributes->get('class')">
    <div @class(['lp-sel', 'lp-ctl-frame' => ! $inline, 'is-invalid' => $erro, 'is-disabled' => $desabilitado])>
        <select {{ $select }}>
            @if ($placeholder !== false && ! $multiplo)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($lista as $op)
                <option value="{{ $op['valor'] }}" @selected(in_array($op['valor'], $selecionados, true)) @disabled($op['desabilitada'])>{{ $op['rotulo'] }}</option>
            @endforeach
        </select>
        @unless ($multiplo)
            <span class="lp-ctl-suffix lp-sel-seta" aria-hidden="true">{!! \Celke\Kole\Icones::svg('chevron-down') !!}</span>
        @endunless
    </div>
</x-kole::campo>
