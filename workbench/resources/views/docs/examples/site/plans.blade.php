<div class="demo-stack">
    <div class="demo-grid-2">
        <x-kole::pricing-card name="Essencial" price="49" period="/mês" :items="['1 loja', 'Até 3 usuários', 'Pedidos e estoque']">
            <x-slot:action><x-kole::button label="Assinar" appearance="outline" block /></x-slot:action>
        </x-kole::pricing-card>
        <x-kole::pricing-card name="Completo" description="Para quem tem mais de uma loja." price="99" period="/mês" featured
                              :items="['Lojas ilimitadas', 'Usuários ilimitados', 'Relatórios e integrações']">
            <x-slot:action><x-kole::button label="Assinar" severity="accent" block /></x-slot:action>
        </x-kole::pricing-card>
    </div>
    <x-kole::testimonial-card name="Marta Oliveira" role="Dona do Empório Sabor" text="Fechamos o caixa em 10 minutos, não mais em uma hora." :rating="5" />
    <x-kole::cta-banner title="Pronto para começar?" description="Teste grátis por 14 dias, sem cartão.">
        <x-slot:actions><x-kole::button label="Criar conta" severity="accent" /></x-slot:actions>
    </x-kole::cta-banner>
</div>
