<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Campo;
use Celke\Kole\Facades\Kole;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

class ComponentesTest extends TestCase
{
    private function comErros(array $erros, array $old = []): void
    {
        $bag = (new ViewErrorBag)->put('default', new MessageBag($erros));
        $this->app['session']->put('errors', $bag);
        $this->app['session']->put('_old_input', $old);
        $this->app['request']->setLaravelSession($this->app['session.store']);
    }

    public function test_estrutura_usa_o_registro_do_kole(): void
    {
        Kole::menu(fn () => [['itens' => [['rotulo' => 'Painel', 'icone' => 'house', 'route' => 'inicio']]]]);
        Kole::usuario(fn ($u) => ['nome' => $u->name, 'cargo' => 'Gerente']);
        $this->actingAs((new \Illuminate\Foundation\Auth\User)->forceFill(['name' => 'Ana Lima']));

        $html = $this->renderizar('<x-kole::estrutura>Conteúdo da página</x-kole::estrutura>');

        $this->assertStringContainsString('Sistema Teste', $html);
        $this->assertMatchesRegularExpression('#class="lp-nav-it lp-active"\s+href="'.preg_quote(url('/'), '#').'"\s+aria-current="page"#', $html);
        $this->assertStringContainsString('Ana Lima', $html);
        $this->assertStringContainsString('lp-av-ini" aria-hidden="true">AL</span>', $html);
        $this->assertStringContainsString('Conteúdo da página', $html);
        $this->assertStringContainsString('id="lp-confirmacao"', $html);
        $this->assertStringContainsString('data-lp-toasts', $html);
    }

    public function test_campo_texto_usa_old_e_erro(): void
    {
        $this->comErros(['endereco.cidade' => ['Informe a cidade.']], ['endereco' => ['cidade' => 'Curitiba']]);

        $html = $this->renderizar('<x-kole::campo-texto nome="endereco.cidade" rotulo="Cidade" valor="Antiga" obrigatorio class="lp-col-2" placeholder="Cidade" />');

        $this->assertStringContainsString('name="endereco[cidade]"', $html);
        $this->assertStringContainsString('value="Curitiba"', $html);
        $this->assertStringContainsString('Informe a cidade.', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('class="lp-campo lp-col-2"', $html);
        $this->assertStringContainsString('placeholder="Cidade"', $html);
        $this->assertStringContainsString('required="required"', $html);
    }

    public function test_select_marca_o_valor_atual(): void
    {
        $html = $this->renderizar('<x-kole::campo-select nome="uf" :opcoes="[\'PR\' => \'Paraná\', \'SP\' => \'São Paulo\']" valor="SP" />');

        $this->assertStringContainsString('<option value="SP" selected >São Paulo</option>', $html);
        $this->assertStringContainsString('<option value="">Selecione…</option>', $html);
    }

    public function test_marcacao_respeita_old_desmarcado(): void
    {
        $this->comErros([], ['ativo' => '0']);
        $html = $this->renderizar('<x-kole::campo-marcacao nome="ativo" rotulo="Ativo" :valor="true" />');

        $this->assertStringContainsString('<input type="hidden" name="ativo" value="0">', $html);
        $this->assertStringNotContainsString('checked', $html);
    }

    public function test_form_leva_csrf_metodo_e_pendencias(): void
    {
        $this->app['session']->start();
        $this->comErros(['nome' => ['x'], 'email' => ['y']]);

        $html = $this->renderizar('<x-kole::form titulo="Editar" action="/usuarios/1" metodo="put" voltar="/usuarios">campos</x-kole::form>');

        $this->assertMatchesRegularExpression('/method="POST"\s+action="\/usuarios\/1"/', $html);
        $this->assertStringContainsString('name="_method" value="PUT"', $html);
        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('2 campo(s) a corrigir', $html);
        $this->assertStringContainsString('href="/usuarios"', $html);
    }

    public function test_paginacao_do_laravel(): void
    {
        $p = new LengthAwarePaginator(range(1, 10), 95, 10, 5, ['path' => '/usuarios']);
        $html = $this->renderizar('<x-kole::paginacao :paginador="$p" />', ['p' => $p]);

        $this->assertStringContainsString('Exibindo <strong>41–50</strong> de 95', $html);
        $this->assertStringContainsString('aria-current="page">5</span>', $html);
        $this->assertStringContainsString('href="/usuarios?page=4"', $html);
        $this->assertStringContainsString('lp-pag-gap', $html);
    }

    public function test_tabela_vazia_mostra_vazio(): void
    {
        $p = new LengthAwarePaginator([], 0, 10, 1);
        $html = $this->renderizar('<x-kole::tabela :paginador="$p" vazio-titulo="Nenhum usuário"><tr><td>x</td></tr></x-kole::tabela>', ['p' => $p]);

        $this->assertStringContainsString('Nenhum usuário', $html);
        $this->assertStringNotContainsString('<table', $html);
    }

    public function test_botao_link_e_so_icone(): void
    {
        $html = $this->renderizar('<x-kole::botao icone="trash-2" severidade="err" dica="Remover" />');

        $this->assertStringContainsString('class="lp-btn lp-btn--solido lp-btn--err lp-btn--icone"', $html);
        $this->assertStringContainsString('aria-label="Remover"', $html);
        $this->assertStringContainsString('type="button"', $html);
    }

    public function test_nomes_de_campo(): void
    {
        $this->assertSame('itens[0][nome]', Campo::atributoNome('itens.0.nome'));
        $this->assertSame('itens.0.nome', Campo::chave('itens[0][nome]'));
        $this->assertSame('tags', Campo::chave('tags[]'));
    }

    public function test_marca_da_config_com_logo_insegura(): void
    {
        $marca = Kole::marca(['logo' => 'javascript:alert(1)', 'href' => 'javascript:x']);

        $this->assertNull($marca['logo']);
        $this->assertSame('/', $marca['href']);
    }
}
