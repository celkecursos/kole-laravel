<div class="demo-stack-p">
    <x-kole::checkbox-field name="terms" label="Li e aceito os termos de uso" required />
    <x-kole::checkbox-field name="warnings" label="Receber avisos por e-mail" tooltip="Pedidos, pagamentos e entregas." :value="true" />
    {{-- switch: on/off with immediate effect --}}
    <x-kole::checkbox-field name="active" label="Produto ativo no catálogo" appearance="switch" :value="true" />
    <x-kole::checkbox-field name="locked" label="Desabilitado" :value="true" disabled />
</div>
