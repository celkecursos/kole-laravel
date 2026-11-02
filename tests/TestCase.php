<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Icones;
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
        $app['config']->set('kole.marca.nome', 'Sistema Teste');
    }

    protected function defineRoutes($router): void
    {
        $router->get('/', fn () => 'inicio')->name('inicio');
        $router->get('/usuarios', fn () => 'lista')->name('usuarios.index');
        $router->get('/usuarios/novo', fn () => 'novo')->name('usuarios.create');
        $router->get('/relatorios', fn () => 'rel')->name('relatorios');
    }

    protected function tearDown(): void
    {
        Icones::redefinir();
        parent::tearDown();
    }

    /** Renderiza um trecho Blade com os componentes do pacote. */
    protected function renderizar(string $template, array $dados = []): string
    {
        return Blade::render($template, $dados);
    }
}
