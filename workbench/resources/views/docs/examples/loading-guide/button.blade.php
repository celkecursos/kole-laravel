<div class="demo-line">
    {{-- loading: the button stays focusable and refuses repeated clicks --}}
    <x-kole::button label="Enviando…" icon="send" :loading="true" />
    <x-kole::row-action icon="download" label="Baixar nota" severity="primary" :loading="true" />
</div>
