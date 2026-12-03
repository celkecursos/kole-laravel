{{--
    Confirmation dialog used by [data-kl-confirm] and Kole.confirm().
    <x-kole::app-shell> already includes it; on a page without it, add it once.

    <form method="POST" action="…" data-kl-confirm="O usuário será removido." data-kl-confirm-title="Remover usuário?"
          data-kl-confirm-label="Remover" data-kl-confirm-severity="danger">
--}}
@once
    <div id="kl-confirm" class="kl-overlay" data-kl-dismissible="true" hidden>
        <div class="kl-dialog kl-dialog--small kl-confirm" role="alertdialog" aria-modal="true" aria-labelledby="kl-confirm-title" aria-describedby="kl-confirm-msg" tabindex="-1">
            <div class="kl-confirm-head">
                <span class="kl-confirm-badge" data-sev-confirm="pri" data-kl-confirm-dialog-badge>
                    @foreach (['info', 'circle-check', 'triangle-alert', 'trash-2', 'circle-alert'] as $ic)
                        <span data-kl-confirm-dialog-icon="{{ $ic }}" @if ($ic !== 'info') hidden @endif>{!! \Celke\Kole\Icons::svg($ic) !!}</span>
                    @endforeach
                </span>
                <span class="kl-confirm-title" id="kl-confirm-title" data-kl-confirm-dialog-title>Confirmar?</span>
            </div>
            <p class="kl-confirm-msg" id="kl-confirm-msg" data-kl-confirm-dialog-message hidden></p>
            <div class="kl-confirm-footer">
                <x-kole::button label="{{ __('kole::messages.common.cancel') }}" appearance="text" severity="secondary" data-kl-confirm-dialog-reject />
                <x-kole::button label="{{ __('kole::messages.common.confirm') }}" data-kl-confirm-dialog-accept data-foco-inicial />
            </div>
        </div>
    </div>
@endonce
