{{-- Foto ou iniciais. Tamanho por classe (sem style inline): defina --av-size no CSS do app. --}}
@props([
    'foto' => null,
    'nome' => null,
    'iniciais' => null,
    'tom' => 'claro',
    'formato' => 'circulo',
])
@php
    $foto = \Celke\Kole\Url::imagem($foto);
    if ($iniciais === null) {
        $partes = preg_split('/\s+/u', trim((string) $nome), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $iniciais = $partes
            ? mb_strtoupper(mb_substr($partes[0], 0, 1).(count($partes) > 1 ? mb_substr(end($partes), 0, 1) : ''))
            : '';
    }
    $tom = in_array($tom, ['claro', 'escuro'], true) ? $tom : 'claro';
    $formato = in_array($formato, ['circulo', 'quadrado'], true) ? $formato : 'circulo';
@endphp
<span {{ $attributes->class(['lp-av', "lp-av--{$formato}", "lp-av--{$tom}"]) }} @if ($nome) title="{{ $nome }}" @endif>
    @if ($foto)
        <img src="{{ $foto }}" alt="" loading="lazy">
    @else
        <span class="lp-av-ini" aria-hidden="true">{{ $iniciais }}</span>
    @endif
</span>
