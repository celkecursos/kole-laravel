<?php

namespace Celke\Kole;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class KoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/kole.php', 'kole');
        // a config/kole.php published in 0.x (marca, tema…): read with the 1.0 names
        Legacy::config($this->app['config']);
        // 0.x class names (Icones, Campo, Navegacao\\Menu): same classes, until 2.0
        Legacy::registerAliases();
        $this->app->singleton(KoleManager::class);
    }

    public function boot(): void
    {
        $views = __DIR__.'/../resources/views';

        // <x-kole::button>, <x-kole::app-shell>… and the kole::* views
        $this->loadViewsFrom($views, 'kole');
        // texts in pt-BR, en and es (the app's locale picks): __('kole::messages.common.close')
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'kole');
        Blade::anonymousComponentPath($views.'/components', 'kole');
        // the language picker's middleware (?kl-language=en): ->middleware('kole.language') or in the web group
        $this->app['router']->aliasMiddleware('kole.language', Http\Middleware\SetLanguage::class);

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/kole.php' => config_path('kole.php')], 'kole-config');

            // to customize a component's HTML (the app becomes the owner of the copy)
            $this->publishes([$views => resource_path('views/vendor/kole')], 'kole-views');

            // project without Vite: CSS, JS and fonts ready in public/vendor/kole
            $this->publishes([
                __DIR__.'/../resources/css' => public_path('vendor/kole/css'),
                __DIR__.'/../resources/js' => public_path('vendor/kole/js'),
            ], 'kole-assets');
        }
    }
}
