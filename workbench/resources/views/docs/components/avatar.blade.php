<x-doc-page slug="avatar" :components="['avatar', 'avatar-group']">
    <x-slot:notes>
        <ul class="doc-list">
            <li>Sem foto, mostra as iniciais do nome (primeiro e último). A foto passa pelo filtro de URL: só caminhos relativos e http(s).</li>
            <li>O selo sobre o avatar (<code class="doc-c">WithBadge</code>) chega num próximo lote.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
