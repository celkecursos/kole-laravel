<?php

namespace Celke\Kole;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class KoleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/kole.php', 'kole');
        $this->app->singleton(KoleManager::class);
    }

    public function boot(): void
    {
        $views = __DIR__.'/../resources/views';

        // <x-kole::botao>, <x-kole::estrutura>… e as views kole::*
        $this->loadViewsFrom($views, 'kole');
        Blade::anonymousComponentPath($views.'/components', 'kole');

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/kole.php' => config_path('kole.php')], 'kole-config');

            // para personalizar o HTML de um componente (o app passa a ser dono da cópia)
            $this->publishes([$views => resource_path('views/vendor/kole')], 'kole-views');

            // projeto sem Vite: CSS, JS e fontes prontos em public/vendor/kole
            $this->publishes([
                __DIR__.'/../resources/css' => public_path('vendor/kole/css'),
                __DIR__.'/../resources/js' => public_path('vendor/kole/js'),
            ], 'kole-assets');
        }
    }
}
