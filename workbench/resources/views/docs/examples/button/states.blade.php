<div class="demo-line">
    {{-- loading: spinner in place of the icon and the click blocked (e.g. while the server answers) --}}
    <x-kole::button label="Salvando…" :loading="true" />
    <x-kole::button label="Desabilitado" disabled />
    {{-- pressed: a toggle button (aria-pressed) --}}
    <x-kole::button label="Favorito" icon="star" appearance="outline" :pressed="true" />
</div>
