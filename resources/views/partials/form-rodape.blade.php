{{-- Rodapé do <x-kole::form>: pendências, ações extras, Cancelar e Salvar. --}}
<div class="lp-form-rodape">
    @if ($pendencias !== null)
        <span @class(['lp-form-pend', 'is-warn' => $pendencias, 'is-ok' => ! $pendencias]) role="status">
            {!! \Celke\Kole\Icones::svg($pendencias ? 'circle-alert' : 'circle-check') !!}
            {{ $pendencias ? "{$pendencias} campo(s) a corrigir" : 'Pronto para salvar' }}
        </span>
    @endif
    <span class="lp-form-rodape-esp"></span>
    {{ $acoes ?? '' }}
    @if ($acoesPadrao)
        @if ($voltar)
            <x-kole::botao :href="$voltar" :rotulo="$leitura ? 'Fechar' : 'Cancelar'" severidade="secundario" />
        @endif
        @unless ($leitura)
            <x-kole::botao type="submit" :form="$formId" :rotulo="$rotuloSalvar" icone="save" />
        @endunless
    @endif
</div>
