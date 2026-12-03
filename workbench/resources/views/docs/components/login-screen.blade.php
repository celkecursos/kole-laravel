@php
    $usage = <<<'BLADE'
{{-- routes/web.php: GET /login shows, POST /login checks --}}
<x-kole::page title="Entrar" :vite="['resources/css/app.css', 'resources/js/app.js']">
    <x-kole::login-screen
        :action="route('login')"
        identifier="cpf"
        variant="content"
        :intro="[
            'tagline' => 'Plataforma comercial',
            'title' => 'Vendas, estoque e clientes num só lugar.',
            'highlights' => [
                ['icon' => 'shopping-cart', 'text' => 'Pedidos, produtos e clientes organizados'],
                ['icon' => 'shield', 'text' => 'Acesso seguro com verificação em duas etapas'],
            ],
        ]"
        :brand="['name' => 'Celke', 'subtitle' => 'Painel administrativo', 'logo' => '/logo.svg']"
        :error="$errors->first('login')"
        {{-- the controller came back with ->with('login.code', true): the code dialog opens --}}
        :ask-code="session('login.code')"
        :code-action="route('login.code')"
        :code-error="$errors->first('code')"
        :password-link="route('password.request')"
    />
</x-kole::page>
BLADE;
@endphp
<x-doc-page slug="login-screen">
    <p class="doc-p">{{ tc('A tela ocupa a janela inteira, por isso o exemplo abre numa página própria. Teste com qualquer CPF válido; a senha 123456 pede o código (também 123456).') }}</p>
    <div class="demo-line">
        <x-kole::button :label="t('docs.loginScreen.texts.openPresentation')" icon="log-in" href="/login" />
        <x-kole::button :label="t('docs.loginScreen.texts.openFormOnly')" icon="lock" appearance="outline" href="/login/simple" />
    </div>
    <h3 class="doc-example-title">{{ t('docs.loginScreen.texts.code') }}</h3>
    <x-kole::code-block language="blade" :code="$usage" />
    <x-slot:notes>
        <ul class="doc-list">
            <li>{{ tc('O formulário faz POST para action com @csrf; o controller devolve o erro (withErrors), ou volta com login.code para abrir a etapa do código.') }}</li>
            <li>{{ tc('identifier escolhe o campo de usuário (cpf, email ou user); o CPF já vem com máscara e validação.') }}</li>
            <li>{{ tc('variant="form" tira a apresentação e deixa só o cartão centralizado.') }}</li>
            <li>{{ t('docs.loginScreen.texts.fillsWholeWindowOutside') }}</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
