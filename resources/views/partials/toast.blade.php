<div class="lp-toast lp-toast--{{ $sev }} lp-toast--suave" @if ($sev === 'err') role="alert" @endif @if ($duracao !== null) data-lp-duracao="{{ $duracao }}" @endif>
    {!! \Celke\Kole\Icones::svg($icone, 'lp-toast-ic') !!}
    <div class="lp-toast-corpo">
        <strong class="lp-toast-titulo">{{ $titulo }}</strong>
        @if ($detalhe !== null)
            <span class="lp-toast-detalhe">{{ $detalhe }}</span>
        @endif
    </div>
    <button type="button" class="lp-toast-fechar" aria-label="Fechar aviso" data-lp-toast-fechar>{!! \Celke\Kole\Icones::svg('x') !!}</button>
</div>
