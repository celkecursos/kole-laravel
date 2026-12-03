<div class="demo-stack-p">
    {{-- in an area: when the content doesn't have a known shape --}}
    <x-kole::loading message="Carregando o painel" />
    {{-- blocking: covers the screen and holds focus; only when nothing can be used --}}
    <div class="demo-line"><x-kole::button label="Gerar relatório" icon="file-text" data-kl-open="gerando-relatorio" /></div>
    <x-kole::dialog id="gerando-relatorio" title="Gerar relatório" icon="file-text" size="small">
        <x-kole::loading message="Gerando relatório" />
        <x-slot:footer><x-kole::button label="Fechar" severity="secondary" data-kl-close /></x-slot:footer>
    </x-kole::dialog>
</div>
