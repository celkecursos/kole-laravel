<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Facades\Kole;
use Celke\Kole\Navigation\Menu;
use Illuminate\Support\Facades\Gate;

class MenuTest extends TestCase
{
    private function definition(): array
    {
        return [
            ['items' => [['label' => 'Painel', 'icon' => 'house', 'route' => 'start']]],
            ['label' => 'Cadastros', 'items' => [
                ['label' => 'Usuários', 'icon' => 'users', 'children' => [
                    ['label' => 'Lista', 'route' => 'usuarios.index'],
                    ['label' => 'Novo usuário', 'route' => 'usuarios.create'],
                ]],
                ['label' => 'Rota que ainda não existe', 'route' => 'nao.existe'],
                ['label' => 'Relatórios', 'route' => 'relatorios', 'reload' => true],
            ]],
        ];
    }

    public function test_item_with_missing_route_is_dropped_without_error(): void
    {
        $menu = new Menu($this->definition(), '/');
        $rotulos = array_column($menu->sections()[1]['items'], 'label');

        $this->assertNotContains('Rota que ainda não existe', $rotulos);
        $this->assertSame(['Usuários', 'Relatórios'], $rotulos);
    }

    public function test_permission_hides_item_and_empty_group(): void
    {
        Gate::define('ver-usuarios', fn ($user = null) => false);
        $def = $this->definition();
        $def[1]['items'][0]['children'][0]['can'] = 'ver-usuarios';
        $def[1]['items'][0]['children'][1]['can'] = 'ver-usuarios';

        $menu = new Menu($def, '/');

        $this->assertSame(['Relatórios'], array_column($menu->sections()[1]['items'], 'label'));
    }

    public function test_active_is_the_most_specific_route(): void
    {
        $menu = new Menu($this->definition(), '/usuarios/novo');
        $group = $menu->sections()[1]['items'][0];

        $this->assertTrue($group['hasActive']);
        $this->assertFalse($group['children'][0]['active']);
        $this->assertTrue($group['children'][1]['active']);
    }

    public function test_prefix_outside_the_menu_lights_the_parent(): void
    {
        $menu = new Menu($this->definition(), '/usuarios/12/editar');

        $this->assertTrue($menu->sections()[1]['items'][0]['children'][0]['active']);
        $this->assertFalse($menu->sections()[0]['items'][0]['active'], '"/" só casa com "/"');
    }

    public function test_breadcrumb_follows_the_menu(): void
    {
        Kole::menu($this->definition());
        $this->get('/usuarios/novo');
        $breadcrumb = Kole::breadcrumb(Kole::resolvedMenu('/usuarios/novo'));

        $this->assertSame(['Início', 'Cadastros', 'Usuários', 'Novo usuário'], array_column($breadcrumb, 'label'));
        $this->assertArrayNotHasKey('route', $breadcrumb[1]);
    }

    public function test_menu_for_inertia_has_the_kole_react_format(): void
    {
        $nav = (new Menu($this->definition(), '/'))->toInertia();

        $this->assertSame(['items' => [['label' => 'Painel', 'icon' => 'house', 'route' => url('/')]]], $nav[0]);
        $this->assertSame('Cadastros', $nav[1]['label']);
        $this->assertSame(['label' => 'Relatórios', 'route' => url('/relatorios'), 'reload' => true], $nav[1]['items'][1]);
        $this->assertArrayNotHasKey('active', $nav[1]['items'][0]['children'][0]);
    }

    public function test_loose_list_becomes_one_section(): void
    {
        $menu = new Menu([['label' => 'A', 'href' => '/a'], ['label' => 'B', 'href' => '/b']], '/b');

        $this->assertCount(1, $menu->sections());
        $this->assertSame('/b', $menu->activeRoute());
    }

    public function test_leaves_for_the_search(): void
    {
        $leaves = (new Menu($this->definition(), '/'))->leaves();

        $this->assertSame('Cadastros › Usuários', $leaves[1]['breadcrumb']);
        $this->assertSame('users', $leaves[1]['icon'], 'herda o ícone do grupo');
    }

    public function test_current_route_set_by_the_app_wins_over_the_request_path(): void
    {
        Kole::menu($this->definition());
        $this->get('/'); // the request's path is "/", outside every item

        $this->assertNull(Kole::currentRoute());
        Kole::currentRoute('/usuarios/novo');

        $this->assertSame('/usuarios/novo', Kole::currentRoute());
        $this->assertSame(['Início', 'Cadastros', 'Usuários', 'Novo usuário'], array_column(Kole::breadcrumb(), 'label'));
        $this->assertTrue(Kole::resolvedMenu()->sections()[1]['items'][0]['hasActive']);
    }

    public function test_breadcrumb_shows_a_repeated_name_once(): void
    {
        Kole::menu([['label' => 'Concursos', 'items' => [
            ['label' => 'Concursos', 'icon' => 'briefcase', 'children' => [
                ['label' => 'Concursos', 'route' => 'usuarios.index'],
            ]],
        ]]]);
        $this->get('/usuarios');

        $breadcrumb = Kole::breadcrumb(Kole::resolvedMenu('/usuarios'));

        $this->assertSame(['Início', 'Concursos'], array_column($breadcrumb, 'label'));
        $this->assertNotEmpty($breadcrumb[1]['route'], 'keeps the step with the link');
    }
}
