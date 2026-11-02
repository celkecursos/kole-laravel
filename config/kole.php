<?php

return [

    /*
    | Marca no topo da sidebar e na tela de login. `logo` é a URL da imagem
    | (sem ela, aparece um escudo). Os componentes aceitam `:marca` para
    | trocar por página.
    */
    'marca' => [
        'nome' => env('APP_NAME', 'Sistema'),
        'subtitulo' => null,
        'logo' => null,
        'href' => '/',
    ],

    /*
    | Tema enquanto a pessoa não escolhe outro: `sistema` (segue o sistema
    | operacional), `claro` ou `escuro`. Densidade: `compacta`,
    | `confortavel` ou `espacosa`. A escolha fica no navegador, na mesma
    | chave do kole-react (`lp-preferencias`).
    */
    'tema' => 'sistema',
    'densidade' => 'confortavel',

    /*
    | Como sair o script de tema/sidebar que roda antes da primeira pintura:
    | `inline` (padrão; leva o nonce do Vite::useCspNonce() se houver) ou
    | `arquivo` (<script src> em public/vendor/kole/js, depois do
    | `php artisan vendor:publish --tag=kole-assets`; para CSP sem nonce).
    */
    'scripts' => env('KOLE_SCRIPTS', 'inline'),

    /*
    | Mensagens da sessão que viram aviso (toast) no canto da tela:
    | chave da sessão => severidade (`ok`, `info`, `warn`, `err`).
    | Ex.: return back()->with('sucesso', 'Registro salvo.');
    */
    'flash' => [
        'sucesso' => 'ok',
        'success' => 'ok',
        'status' => 'ok',
        'info' => 'info',
        'aviso' => 'warn',
        'warning' => 'warn',
        'erro' => 'err',
        'error' => 'err',
    ],

    /*
    | Tarja de ambiente no topo da sidebar (ex.: Homologação). `null` = sem
    | tarja. Severidade: `warn`, `err`, `info` ou `neutral`.
    */
    'ambiente' => null,

    /*
    | Versão do sistema no pé da sidebar (`null` = não mostra).
    */
    'versao' => null,

];
