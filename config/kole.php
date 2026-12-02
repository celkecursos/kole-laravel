<?php

return [

    /*
    | Brand at the top of the sidebar and on the login screen. `logo` is the image
    | URL (without it, a shield shows). In the .env: KOLE_BRAND_NAME (default: APP_NAME)
    | and KOLE_BRAND_SUBTITLE. The components take `:brand` to change it per page.
    */
    'brand' => [
        'name' => env('KOLE_BRAND_NAME', env('APP_NAME', 'App')),
        // 'auto' = "Admin panel" in the app's language; any other text is shown as is; null = none
        'subtitle' => env('KOLE_BRAND_SUBTITLE', 'auto'),
        'logo' => null,
        'href' => '/',
    ],

    /*
    | Theme while the person doesn't pick another: `system` (follows the operating
    | system), `light` or `dark`. Density: `compact`, `comfortable` or `spacious`.
    | The choice is kept in the browser, in the same key as kole-react
    | (`kl-preferences`).
    */
    'theme' => 'system',
    'density' => 'comfortable',

    /*
    | How the theme/sidebar script that runs before the first paint goes out:
    | `inline` (default; carries the Vite::useCspNonce() nonce if any) or
    | `file` (<script src> in public/vendor/kole/js, after
    | `php artisan vendor:publish --tag=kole-assets`; for CSP without a nonce).
    */
    'scripts' => env('KOLE_SCRIPTS', 'inline'),

    /*
    | Session messages that become a notice (toast) in the corner of the screen:
    | session key => severity (`success`, `info`, `warning`, `danger`).
    | E.g.: return back()->with('sucesso', 'Registro salvo.');
    */
    'flash' => [
        'sucesso' => 'success',
        'success' => 'success',
        'status' => 'success',
        'info' => 'info',
        'aviso' => 'warning',
        'warning' => 'warning',
        'erro' => 'danger',
        'error' => 'danger',
    ],

    /*
    | Environment band at the top of the sidebar (e.g. Staging). `null` = no
    | band. Severity: `warning`, `danger`, `info` or `neutral`.
    */
    'environment' => null,

    /*
    | System version at the foot of the sidebar and on the login screen. `auto`
    | (default) reads the `version` of the app's composer.json, then of its
    | package.json, then the newest git tag. Any other text is shown as is (e.g.
    | KOLE_VERSION=2.3.1 set by the deploy). `null` = not shown.
    */
    'version' => env('KOLE_VERSION', 'auto'),

    /*
    | Language picker in the topbar of <x-kole::app-shell>: the languages offered
    | (pt-BR, en, es), or null for no picker. The texts of the components follow the
    | app's locale (pt_BR, en, es); the \Celke\Kole\Http\Middleware\SetLanguage
    | middleware keeps the choice in the session.
    */
    'languages' => null,

];
