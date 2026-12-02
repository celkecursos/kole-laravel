<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Icons;
use Celke\Kole\KoleServiceProvider;
use Illuminate\Support\Facades\Blade;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [KoleServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['Kole' => \Celke\Kole\Facades\Kole::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('kole.brand.name', 'Sistema Teste');
        // in memory: testbench.yaml (the workbench site) must not change how the tests store the session
        $app['config']->set('session.driver', 'array');
        // the components' texts follow the app's locale; the tests check the Portuguese ones
        $app['config']->set('app.locale', 'pt_BR');
    }

    protected function defineRoutes($router): void
    {
        $router->get('/', fn () => 'start')->name('start');
        $router->get('/usuarios', fn () => 'list')->name('usuarios.index');
        $router->get('/usuarios/novo', fn () => 'create')->name('usuarios.create');
        $router->get('/relatorios', fn () => 'rel')->name('relatorios');
    }

    protected function tearDown(): void
    {
        Icons::reset();
        parent::tearDown();
    }

    /** Renderiza um trecho Blade com os componentes do pacote. */
    protected function render(string $template, array $data = []): string
    {
        return Blade::render($template, $data);
    }
}
