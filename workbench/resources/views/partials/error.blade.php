{{-- kole-react demo/pages/Error.tsx: /error/401, /error/404, /error/500 take the whole window --}}
@php
    $e = fn (string $k) => t('pages.error.texts.'.$k);
    $brand = ['name' => 'Celke', 'subtitle' => $e('adminPanel')];
    $screen = [
        '401' => ['icon' => 'lock', 'color' => 'warning', 'title' => $e('unauthorizedAccess'), 'text' => 'Você precisa entrar no sistema para ver esta página. Se já entrou, a sua sessão pode ter expirado.'],
        '404' => ['icon' => 'search', 'color' => 'primary', 'title' => $e('pageNotFound'), 'text' => 'Ops! A página que você procura não existe ou mudou de endereço. Confira o endereço digitado ou volte ao início.'],
        '500' => ['icon' => 'triangle-alert', 'color' => 'danger', 'title' => $e('somethingWentWrongOur'), 'text' => 'Tivemos um problema inesperado no servidor. Nada que você fez causou isso. Tente de novo em instantes.'],
    ][$code];
@endphp
<x-kole::page :title="$screen['title']">
    <x-slot:head>
        <link rel="icon" href="/workbench-assets/favicon.ico">
        <link rel="stylesheet" href="/kole/css/kole.css">
        <link rel="stylesheet" href="/workbench-assets/demo.css">
        <link rel="stylesheet" href="/workbench-assets/workbench.css">
        <script type="module" src="/kole/js/kole.js"></script>
        <script type="module" src="/workbench-assets/workbench.js"></script>
    </x-slot:head>
    <x-kole::error-screen :code="$code" :icon="$screen['icon']" :color="$screen['color']" :title="$screen['title']" :brand="$brand">
        <p>{{ tc($screen['text']) }}</p>
        <x-slot:actions>
            @if ($code === '401')
                <x-kole::button :label="$e('sign')" icon="log-in" format="rectangle" href="/login" />
                <x-kole::button :label="$e('backHome')" icon="house" appearance="outline" format="rectangle" href="/" />
            @elseif ($code === '500')
                <x-kole::button :label="$e('tryAgain')" icon="refresh-cw" format="rectangle" data-wb-reload />
                <x-kole::button :label="$e('backHome')" icon="house" appearance="outline" format="rectangle" href="/" />
            @else
                <x-kole::button :label="$e('backHome')" icon="house" format="rectangle" href="/" />
                <x-kole::button :label="$e('backPreviousPage')" icon="arrow-left" appearance="outline" format="rectangle" data-wb-back />
            @endif
        </x-slot:actions>
        @if ($code === '500')
            <x-slot:detail>{{ $e('incidentCode7f3a2c91') }}</x-slot:detail>
        @endif
    </x-kole::error-screen>
</x-kole::page>
