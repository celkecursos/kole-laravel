<div class="demo-stack-p">
    <x-kole::alert severity="warning" title="Assinatura vencendo" message="Renove até sexta para não perder o acesso." dismissible>
        <x-slot:actions>
            <x-kole::button label="Renovar" severity="warning" size="small" />
        </x-slot:actions>
    </x-kole::alert>
    {{-- dismissible: the × removes the alert in the browser (kole.js) --}}
    <x-kole::alert severity="info" message="O × fecha o alerta sem recarregar a página." dismissible />
</div>
