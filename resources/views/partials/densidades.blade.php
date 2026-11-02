@foreach ($densidades as $valor => [$rotulo, $icone])
    <button type="button" @class(['lp-tb-menu-item', 'lp-active' => $valor === 'confortavel'])
            data-lp-densidade="{{ $valor }}" aria-pressed="{{ $valor === 'confortavel' ? 'true' : 'false' }}">
        {!! \Celke\Kole\Icones::svg($icone) !!}
        <span>{{ $rotulo }}</span>
        {!! \Celke\Kole\Icones::svg('check', 'lp-tb-menu-check') !!}
    </button>
@endforeach
