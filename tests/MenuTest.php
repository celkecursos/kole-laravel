<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Facades\Kole;
use Celke\Kole\Navegacao\Menu;
use Illuminate\Support\Facades\Gate;

class MenuTest extends TestCase
{
    private function definicao(): array
    {
        return [
            ['itens' => [['rotulo' => 'Painel', 'icone' => 'house', 'route' => 'inicio']]],
            ['rotulo' => 'Cadastros', 'itens' => [
                ['rotulo' => 'Usuários', 'icone' => 'users', 'filhos' => [
                    ['rotulo' => 'Lista', 'route' => 'usuarios.index'],
                    ['rotulo' => 'Novo usuário', 'route' => 'usuarios.create'],
                ]],
                ['rotulo' => 'Rota que ainda não existe', 'route' => 'nao.existe'],
                ['rotulo' => 'Relatórios', 'route' => 'relatorios', 'recarregar' => true],
            ]],
        ];
    }

    public function test_item_com_rota_inexistente_some_sem_erro(): void
    {
        $menu = new Menu($this->definicao(), '/');
        $rotulos = array_column($menu->secoes()[1]['itens'], 'rotulo');

        $this->assertNotContains('Rota que ainda não existe', $rotulos);
        $this->assertSame(['Usuários', 'Relatórios'], $rotulos);
    }

    public function test_permissao_esconde_item_e_grupo_vazio(): void
    {
        Gate::define('ver-usuarios', fn ($user = null) => false);
        $def = $this->definicao();
        $def[1]['itens'][0]['filhos'][0]['can'] = 'ver-usuarios';
        $def[1]['itens'][0]['filhos'][1]['can'] = 'ver-usuarios';

        $menu = new Menu($def, '/');

        $this->assertSame(['Relatórios'], array_column($menu->secoes()[1]['itens'], 'rotulo'));
    }

    public function test_ativo_e_a_rota_mais_especifica(): void
    {
        $menu = new Menu($this->definicao(), '/usuarios/novo');
        $grupo = $menu->secoes()[1]['itens'][0];

        $this->assertTrue($grupo['temAtivo']);
        $this->assertFalse($grupo['filhos'][0]['ativo']);
        $this->assertTrue($grupo['filhos'][1]['ativo']);
    }

    public function test_prefixo_fora_do_menu_acende_o_pai(): void
    {
        $menu = new Menu($this->definicao(), '/usuarios/12/editar');

        $this->assertTrue($menu->secoes()[1]['itens'][0]['filhos'][0]['ativo']);
        $this->assertFalse($menu->secoes()[0]['itens'][0]['ativo'], '"/" só casa com "/"');
    }

    public function test_trilha_segue_o_menu(): void
    {
        Kole::menu($this->definicao());
        $this->get('/usuarios/novo');
        $trilha = Kole::trilha(Kole::menuResolvido('/usuarios/novo'));

        $this->assertSame(['Início', 'Cadastros', 'Usuários', 'Novo usuário'], array_column($trilha, 'rotulo'));
        $this->assertArrayNotHasKey('rota', $trilha[1]);
    }

    public function test_menu_para_inertia_tem_o_formato_do_kole_react(): void
    {
        $nav = (new Menu($this->definicao(), '/'))->paraInertia();

        $this->assertSame(['itens' => [['rotulo' => 'Painel', 'icone' => 'house', 'rota' => url('/')]]], $nav[0]);
        $this->assertSame('Cadastros', $nav[1]['rotulo']);
        $this->assertSame(['rotulo' => 'Relatórios', 'rota' => url('/relatorios'), 'recarregar' => true], $nav[1]['itens'][1]);
        $this->assertArrayNotHasKey('ativo', $nav[1]['itens'][0]['filhos'][0]);
    }

    public function test_lista_solta_vira_uma_secao(): void
    {
        $menu = new Menu([['rotulo' => 'A', 'rota' => '/a'], ['rotulo' => 'B', 'rota' => '/b']], '/b');

        $this->assertCount(1, $menu->secoes());
        $this->assertSame('/b', $menu->rotaAtiva());
    }

    public function test_folhas_para_a_busca(): void
    {
        $folhas = (new Menu($this->definicao(), '/'))->folhas();

        $this->assertSame('Cadastros › Usuários', $folhas[1]['trilha']);
        $this->assertSame('users', $folhas[1]['icone'], 'herda o ícone do grupo');
    }
}
