<x-doc-page slug="toast" :components="['toasts']">
    <x-slot:notes>
        <ul class="doc-list">
            <li>No Laravel, o aviso vem da sessão: <code class="doc-c">return back()-&gt;with('sucesso', 'Pedido salvo.')</code>. As chaves ficam em <code class="doc-c">config('kole.flash')</code>.</li>
            <li>Em JavaScript: <code class="doc-c">Kole.toast({ severity: 'success', title: 'Salvo' })</code>.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
