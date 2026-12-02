<div class="demo-stack-p">
    <div class="demo-line">
        {{-- any element with data-kl-toggle="id" opens and closes it (and gets aria-expanded) --}}
        <x-kole::button label="Mais filtros" icon="sliders-horizontal" appearance="outline"
            data-kl-toggle="mais-filtros" aria-controls="mais-filtros" aria-expanded="false" />
    </div>
    <x-kole::collapsible id="mais-filtros">
        <p class="demo-p-reset">Os filtros avançados aparecem aqui, com uma animação suave. Fechado, o conteúdo sai do Tab.</p>
    </x-kole::collapsible>
</div>
