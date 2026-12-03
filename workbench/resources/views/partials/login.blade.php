{{-- kole-react demo/pages/Login.tsx: email + password (already filled in); password 123456 asks for the code; code 123456 signs in --}}
@php
    $intro = [
        'tagline' => t('pages.login.texts.salesPlatform'),
        'title' => t('pages.login.texts.salesStockCustomersOne'),
        'description' => t('pages.login.texts.registerOrdersTrackPayments'),
        'highlights' => [
            ['icon' => 'shopping-cart', 'text' => t('pages.login.texts.ordersProductsCustomersOrganized')],
            ['icon' => 'chart-line', 'text' => t('pages.login.texts.revenueAverageTicketUp')],
            ['icon' => 'shield', 'text' => t('pages.login.texts.secureAccessTwoStep')],
        ],
    ];
@endphp
<x-kole::page :title="t('pages.login.texts.adminPanel')">
    <x-slot:head>
        <link rel="icon" href="/workbench-assets/favicon.ico">
        <link rel="stylesheet" href="/kole/css/kole.css">
        <link rel="stylesheet" href="/workbench-assets/demo.css">
        <link rel="stylesheet" href="/workbench-assets/workbench.css">
        <script type="module" src="/kole/js/kole.js"></script>
    </x-slot:head>
    <x-kole::login-screen :variant="$variant" :intro="$intro" identifier="email" :action="route('demo.login')"
                          default-user="demo@exemplo.com" default-password="123456"
                          :brand="['name' => 'Celke', 'subtitle' => t('pages.login.texts.adminPanel')]"
                          :environment="['label' => t('pages.login.texts.staging'), 'severity' => 'warning']"
                          :description="t('pages.login.texts.useAnyValidEmail')" :code-instructions="t('pages.login.texts.demoCodeInstruction')" :error="$errors->first('login')"
                          :ask-code="session('login.code')" :code-action="route('demo.login.code')" :code-error="$errors->first('code')"
                          password-link="/login/forgot-password" :password-link-label="t('pages.login.texts.iForgotMyPassword')" :version="false">
        <x-slot:introExtra>
            {{-- panel illustration: revenue over time (decorative) --}}
            <div class="demo-login-chart" aria-hidden="true">
                <div class="demo-login-chart-head">
                    <span>{{ t('pages.login.texts.revenueLast7Months') }}</span>
                    <span class="demo-login-chart-var">+12,4%</span>
                </div>
                <svg viewBox="0 0 300 90">
                    <defs>
                        <linearGradient id="demo-login-area" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="var(--primary)" stop-opacity="0.35" />
                            <stop offset="100%" stop-color="var(--primary)" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path d="M0 72 L50 64 L100 67 L150 50 L200 46 L250 30 L300 18 L300 90 L0 90 Z" fill="url(#demo-login-area)" />
                    <path d="M0 72 L50 64 L100 67 L150 50 L200 46 L250 30 L300 18" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linejoin="round" />
                    <circle cx="300" cy="18" r="4" fill="var(--brand-light)" />
                </svg>
            </div>
        </x-slot:introExtra>
        <x-slot:actions>
            <a href="{{ $variant === 'content' ? '/login/simple' : '/login' }}">{{ $variant === 'content' ? tc('Ver modelo só com formulário') : tc('Ver modelo com conteúdo') }}</a>
            <a href="/login/register">{{ t('pages.login.texts.createAnAccount') }}</a>
            <a href="/">{{ t('pages.login.texts.backDashboard') }}</a>
        </x-slot:actions>
        <x-slot:footer>Celke Kole · v1.1.0</x-slot:footer>
    </x-kole::login-screen>
</x-kole::page>
