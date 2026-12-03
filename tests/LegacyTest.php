<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Facades\Kole;
use Celke\Kole\Legacy;
use Celke\Kole\Navigation\Menu;

/** What an app on 0.x hands to the package (Portuguese keys and values) keeps working in 1.0. */
class LegacyTest extends TestCase
{
    public function test_keys_and_values_of_an_item(): void
    {
        $item = Legacy::keys(['rotulo' => 'Sair', 'icone' => 'log-out', 'rota' => '/sair', 'destrutivo' => true, 'severidade' => 'err']);

        $this->assertSame(['label' => 'Sair', 'icon' => 'log-out', 'route' => '/sair', 'destructive' => true, 'severity' => 'danger'], $item);
    }

    public function test_new_key_wins_and_route_params_are_left_alone(): void
    {
        $item = Legacy::keys(['label' => 'Novo', 'rotulo' => 'Antigo', 'params' => ['nome' => 'x'], 'filhos' => [['rotulo' => 'Filho']]]);

        $this->assertSame('Novo', $item['label']);
        $this->assertSame(['nome' => 'x'], $item['params']);
        $this->assertSame([['label' => 'Filho']], $item['children']);
    }

    public function test_menu_definition_in_the_old_format(): void
    {
        $menu = new Menu([
            ['itens' => [['rotulo' => 'Painel', 'icone' => 'house', 'route' => 'start']]],
            ['rotulo' => 'Cadastros', 'itens' => [
                ['rotulo' => 'Usuários', 'filhos' => [['rotulo' => 'Lista', 'route' => 'usuarios.index']]],
                ['rotulo' => 'Site', 'rota' => '/site', 'visivel' => false],
                ['rotulo' => 'Relatórios', 'rota' => '/relatorios'],
            ]],
        ], '/relatorios');

        $sections = $menu->sections();
        $this->assertSame('Painel', $sections[0]['items'][0]['label']);
        $this->assertSame(['Usuários', 'Relatórios'], array_column($sections[1]['items'], 'label'));
        $this->assertSame('/relatorios', $menu->activeRoute());
    }

    public function test_user_and_notifications_in_the_old_format(): void
    {
        Kole::user(['nome' => 'Ana Lima', 'cargo' => 'Gerente']);
        Kole::notifications([['titulo' => 'Pedido novo', 'naoLida' => true]]);

        $html = $this->render('<x-kole::app-shell :nav="[]">x</x-kole::app-shell>');

        $this->assertStringContainsString('Ana Lima', $html);
        $this->assertStringContainsString('Gerente', $html);
        $this->assertStringContainsString('Pedido novo', $html);
    }

    public function test_published_config_in_the_old_format(): void
    {
        $config = $this->app['config'];
        $config->set('kole', [
            'marca' => ['nome' => 'Sistema Antigo', 'subtitulo' => 'Gestão'],
            'tema' => 'escuro',
            'densidade' => 'compacta',
            'flash' => ['sucesso' => 'ok', 'erro' => 'err'],
            'scripts' => 'arquivo',
        ]);

        Legacy::config($config);

        $this->assertSame(['name' => 'Sistema Antigo', 'subtitle' => 'Gestão'], $config->get('kole.brand'));
        $this->assertSame('dark', $config->get('kole.theme'));
        $this->assertSame('compact', $config->get('kole.density'));
        $this->assertSame(['sucesso' => 'success', 'erro' => 'danger'], $config->get('kole.flash'));
        $this->assertSame('file', $config->get('kole.scripts'));
        $this->assertNull($config->get('kole.marca'));
    }

    public function test_old_method_and_class_names(): void
    {
        Kole::usuario(['nome' => 'Ana']);
        $this->assertSame(['name' => 'Ana'], Kole::usuarioAtual());

        $this->assertStringContainsString('<svg', \Celke\Kole\Icones::svg('house'));
        $this->assertTrue(\Celke\Kole\Icons::existe('house'));
        $this->assertSame('endereco[cidade]', \Celke\Kole\Campo::atributoNome('endereco.cidade'));
        $this->assertNull(\Celke\Kole\Url::imagem('javascript:alert(1)'));
        $this->assertSame(['Painel'], array_column((new \Celke\Kole\Navegacao\Menu([['rotulo' => 'Painel', 'rota' => '/']]))->folhas(), 'label'));
    }

    public function test_unknown_method_still_fails(): void
    {
        $this->expectException(\BadMethodCallException::class);
        Kole::naoExiste();
    }

    public function test_breadcrumb_items_in_the_old_format(): void
    {
        $html = $this->render('<x-kole::breadcrumb :items="[[\'rotulo\' => \'Início\', \'rota\' => \'/\'], [\'rotulo\' => \'Pedidos\']]" />');

        $this->assertStringContainsString('Início', $html);
        $this->assertStringContainsString('href="/"', $html);
        $this->assertStringContainsString('Pedidos', $html);
    }

    public function test_session_message_in_the_old_format(): void
    {
        $this->app['session']->start();
        $this->app['session']->put('erro', ['titulo' => 'Não foi possível salvar', 'detalhe' => 'Tente de novo.']);

        $html = $this->render('<x-kole::toasts />');

        $this->assertSame(1, substr_count($html, 'Não foi possível salvar'));
        $this->assertStringContainsString('Tente de novo.', $html);
        $this->assertStringNotContainsString('>Tente de novo.</strong>', $html);
    }
}
