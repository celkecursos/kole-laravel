{{--
    Seção do formulário: card com título e grade de campos (4 colunas na
    página, 3 em diálogo). Larguras: class="lp-col-2", "lp-col-3" ou
    "lp-col-full" no campo. `:colunas="2"` muda a grade (1 a 6). `modal`:
    visual de seção dentro de <x-kole::dialogo>. Slot `acoes`: botões no cabeçalho.
--}}
@props(['legenda' => '', 'icone' => null, 'colunas' => null, 'modal' => false])
@php
    $id = 'lp-sec-'.\Illuminate\Support\Str::random(6);
    $colunas = $colunas !== null ? max(1, min(6, (int) $colunas)) : null;
    $grade = \Illuminate\Support\Arr::toCssClasses(['lp-fsec-grade', 'tem-colunas' => $colunas, "lp-colunas-{$colunas}" => $colunas]);
@endphp
@if ($modal)
    <fieldset {{ $attributes->class(['lp-fsec', 'lp-fsec--modal', 'tem-acoes' => isset($acoes)])->merge(['id' => $id]) }}>
        <legend class="lp-fsec-legenda-up">{!! \Celke\Kole\Icones::svg($icone) !!}{{ $legenda }}</legend>
        @isset($acoes)
            <div class="lp-fsec-acoes lp-fsec-acoes--borda">{{ $acoes }}</div>
        @endisset
        <div class="{{ $grade }}">{{ $slot }}</div>
    </fieldset>
@else
    <section {{ $attributes->class(['lp-fsec', 'lp-fsec--pagina'])->merge(['id' => $id]) }} aria-labelledby="{{ $id }}-t">
        <div class="lp-fsec-legenda">
            {!! \Celke\Kole\Icones::svg($icone) !!}
            <span class="lp-fsec-legenda-txt" id="{{ $id }}-t">{{ $legenda }}</span>
            @isset($acoes)
                <span class="lp-fsec-acoes">{{ $acoes }}</span>
            @endisset
        </div>
        <div class="{{ $grade }}">{{ $slot }}</div>
    </section>
@endif
