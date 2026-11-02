{{--
    Diálogo de confirmação usado por [data-lp-confirmar] e Kole.confirmar().
    A <x-kole::estrutura> já inclui; em página sem ela, coloque uma vez.

    <form method="POST" action="…" data-lp-confirmar="O usuário será removido." data-lp-confirmar-titulo="Remover usuário?"
          data-lp-confirmar-rotulo="Remover" data-lp-confirmar-severidade="err">
--}}
@once
    <div id="lp-confirmacao" class="lp-sobre" data-lp-dispensavel="true" hidden>
        <div class="lp-dlg lp-dlg--pequeno lp-conf" role="alertdialog" aria-modal="true" aria-labelledby="lp-confirmacao-titulo" aria-describedby="lp-confirmacao-msg" tabindex="-1">
            <div class="lp-conf-cab">
                <span class="lp-conf-selo" data-sev-conf="pri" data-lp-conf-selo>
                    @foreach (['info', 'circle-check', 'triangle-alert', 'trash-2', 'circle-alert'] as $ic)
                        <span data-lp-conf-ic="{{ $ic }}" @if ($ic !== 'info') hidden @endif>{!! \Celke\Kole\Icones::svg($ic) !!}</span>
                    @endforeach
                </span>
                <span class="lp-conf-titulo" id="lp-confirmacao-titulo" data-lp-conf-titulo>Confirmar?</span>
            </div>
            <p class="lp-conf-msg" id="lp-confirmacao-msg" data-lp-conf-mensagem hidden></p>
            <div class="lp-conf-rodape">
                <x-kole::botao rotulo="Cancelar" aparencia="texto" severidade="secundario" data-lp-conf-recusar />
                <x-kole::botao rotulo="Confirmar" data-lp-conf-aceitar data-foco-inicial />
            </div>
        </div>
    </div>
@endonce
