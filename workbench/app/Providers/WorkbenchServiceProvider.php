<?php

namespace Workbench\App\Providers;

use Celke\Kole\Facades\Kole;
use Illuminate\Support\ServiceProvider;
use Workbench\App\Docs\Catalog;

/** The documentation site of the package (composer serve): menu, user and sample notifications. */
class WorkbenchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // the site keeps sessions between requests (flash messages, old input); the package tests don't
        if (! $this->app->runningUnitTests()) {
            config(['session.driver' => 'file', 'cache.default' => 'file']);
        }
    }

    public function boot(): void
    {
        // the package tests (testbench.yaml is read by them too) keep their own setup
        if ($this->app->runningUnitTests()) {
            return;
        }

        // finance categories (kole-react's demo registers the same lucide icons)
        \Celke\Kole\Icons::register([
            'car' => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
            'gamepad-2' => '<line x1="6" x2="10" y1="11" y2="11"/><line x1="8" x2="8" y1="9" y2="13"/><line x1="15" x2="15.01" y1="12" y2="12"/><line x1="18" x2="18.01" y1="10" y2="10"/><path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/>',
            'graduation-cap' => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
            'heart-pulse' => '<path d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5"/><path d="M3.22 13H9.5l.5-1 2 4.5 2-7 1.5 3.5h5.27"/>',
            'megaphone' => '<path d="M11 6a13 13 0 0 0 8.4-2.8A1 1 0 0 1 21 4v12a1 1 0 0 1-1.6.8A13 13 0 0 0 11 14H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2z"/><path d="M6 14a12 12 0 0 0 2.4 7.2 2 2 0 0 0 3.2-2.4A8 8 0 0 1 10 14"/><path d="M8 6v8"/>',
            'plane' => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
            'shirt' => '<path d="M20.38 3.46 16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/>',
            'shopping-basket' => '<path d="m15 11-1 9"/><path d="m19 11-4-7"/><path d="M2 11h20"/><path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/><path d="M4.5 15.5h15"/><path d="m5 11 4-7"/><path d="m9 11 1 9"/>',
            'utensils' => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
        ]);
        // an icon outside the package's set (the template site's "Quick start" uses Lucide's zap)
        \Celke\Kole\Icons::register(['zap' => '<path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/>']);

        config([
            'kole.environment' => ['label' => 'Workbench', 'severity' => 'info'],
            'kole.version' => 'auto',
            // the topbar language picker, as in kole-react's demo
            'kole.languages' => ['pt-BR', 'en', 'es'],
        ]);

        // ?kl-language=en keeps the choice in the session (pt_BR when nothing was chosen: APP_LOCALE)
        $this->app['router']->pushMiddlewareToGroup('web', \Celke\Kole\Http\Middleware\SetLanguage::class);
        // the examples' pt-BR sample texts in the chosen language (kole-react's content table)
        $this->app['router']->pushMiddlewareToGroup('web', \Workbench\App\Http\TranslateSamples::class);

        Kole::menu(fn () => Catalog::menu());
        Kole::user(['name' => 'Gabrielly Ribeiro da Silva', 'role' => 'Gerente comercial']);
        Kole::userMenu([
            ['label' => 'Meu perfil', 'icon' => 'user', 'href' => '/profile'],
            ['label' => 'Repositório', 'icon' => 'code', 'href' => 'https://github.com/celkecursos/kole-laravel', 'target' => '_blank'],
        ]);
        Kole::notifications([
            ['title' => 'Novo pedido', 'description' => 'Pedido #123 aguardando aprovação', 'time' => 'há 5 min', 'icon' => 'shopping-cart', 'unread' => true, 'href' => '/'],
            ['title' => 'Estoque baixo', 'description' => '3 produtos abaixo do mínimo', 'time' => 'há 1 h', 'icon' => 'triangle-alert', 'href' => '/'],
        ]);
    }
}
