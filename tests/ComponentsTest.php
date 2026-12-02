<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Field;
use Celke\Kole\Facades\Kole;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

class ComponentsTest extends TestCase
{
    private function withErrors(array $errorList, array $old = []): void
    {
        $bag = (new ViewErrorBag)->put('default', new MessageBag($errorList));
        $this->app['session']->put('errors', $bag);
        $this->app['session']->put('_old_input', $old);
        $this->app['request']->setLaravelSession($this->app['session.store']);
    }

    public function test_app_shell_uses_the_kole_registry(): void
    {
        Kole::menu(fn () => [['items' => [['label' => 'Painel', 'icon' => 'house', 'route' => 'start']]]]);
        Kole::user(fn ($u) => ['name' => $u->name, 'role' => 'Gerente']);
        $this->actingAs((new \Illuminate\Foundation\Auth\User)->forceFill(['name' => 'Ana Lima']));

        $html = $this->render('<x-kole::app-shell>Conteúdo da página</x-kole::app-shell>');

        $this->assertStringContainsString('Sistema Teste', $html);
        $this->assertMatchesRegularExpression('#class="kl-nav-item kl-active"\s+href="'.preg_quote(url('/'), '#').'"\s+aria-current="page"#', $html);
        $this->assertStringContainsString('Ana Lima', $html);
        $this->assertStringContainsString('kl-avatar-initials" aria-hidden="true">AL</span>', $html);
        $this->assertStringContainsString('Conteúdo da página', $html);
        $this->assertStringContainsString('id="kl-confirm"', $html);
        $this->assertStringContainsString('data-kl-toasts', $html);
    }

    public function test_text_field_uses_old_input_and_error(): void
    {
        $this->withErrors(['endereco.cidade' => ['Informe a cidade.']], ['endereco' => ['cidade' => 'Curitiba']]);

        $html = $this->render('<x-kole::text-field name="endereco.cidade" label="Cidade" value="Antiga" required class="kl-col-2" placeholder="Cidade" />');

        $this->assertStringContainsString('name="endereco[cidade]"', $html);
        $this->assertStringContainsString('value="Curitiba"', $html);
        $this->assertStringContainsString('Informe a cidade.', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('class="kl-field kl-col-2"', $html);
        $this->assertStringContainsString('placeholder="Cidade"', $html);
        $this->assertStringContainsString('required="required"', $html);
    }

    public function test_select_marks_the_current_value(): void
    {
        $html = $this->render('<x-kole::select-field name="uf" :options="[\'PR\' => \'Paraná\', \'SP\' => \'São Paulo\']" value="SP" />');

        $this->assertStringContainsString('<option value="SP" selected >São Paulo</option>', $html);
        $this->assertStringContainsString('<option value="">Selecione</option>', $html);
    }

    public function test_checkbox_respects_unchecked_old_input(): void
    {
        $this->withErrors([], ['active' => '0']);
        $html = $this->render('<x-kole::checkbox-field name="ativo" label="Ativo" :value="true" />');

        $this->assertStringContainsString('<input type="hidden" name="ativo" value="0">', $html);
        $this->assertStringNotContainsString('checked', $html);
    }

    public function test_form_has_csrf_method_and_pending_count(): void
    {
        $this->app['session']->start();
        $this->withErrors(['name' => ['x'], 'email' => ['y']]);

        $html = $this->render('<x-kole::form title="Editar" action="/usuarios/1" method="put" back="/usuarios">campos</x-kole::form>');

        $this->assertMatchesRegularExpression('/method="POST"\s+action="\/usuarios\/1"/', $html);
        $this->assertStringContainsString('name="_method" value="PUT"', $html);
        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('2 campo(s) a corrigir', $html);
        $this->assertStringContainsString('href="/usuarios"', $html);
    }

    public function test_laravel_pagination(): void
    {
        $p = new LengthAwarePaginator(range(1, 10), 95, 10, 5, ['path' => '/usuarios']);
        $html = $this->render('<x-kole::pagination :paginator="$p" />', ['p' => $p]);

        $this->assertStringContainsString('Exibindo <strong>41–50</strong> de 95', $html);
        $this->assertStringContainsString('aria-current="page">5</span>', $html);
        $this->assertStringContainsString('href="/usuarios?page=4"', $html);
        $this->assertStringContainsString('kl-pagination-gap', $html);
    }

    public function test_empty_table_shows_empty_state(): void
    {
        $p = new LengthAwarePaginator([], 0, 10, 1);
        $html = $this->render('<x-kole::table :paginator="$p" empty-title="Nenhum usuário"><tr><td>x</td></tr></x-kole::table>', ['p' => $p]);

        $this->assertStringContainsString('Nenhum usuário', $html);
        $this->assertStringNotContainsString('<table', $html);
    }

    public function test_link_button_and_icon_only(): void
    {
        $html = $this->render('<x-kole::button icon="trash-2" severity="danger" tooltip="Remover" />');

        $this->assertStringContainsString('class="kl-btn kl-btn--solid kl-btn--danger kl-btn--icon"', $html);
        $this->assertStringContainsString('aria-label="Remover"', $html);
        $this->assertStringContainsString('type="button"', $html);
    }

    public function test_field_names(): void
    {
        $this->assertSame('itens[0][nome]', Field::attributeName('itens.0.nome'));
        $this->assertSame('itens.0.nome', Field::key('itens[0][nome]'));
        $this->assertSame('tags', Field::key('tags[]'));
    }

    public function test_config_brand_with_unsafe_logo(): void
    {
        $brand = Kole::brand(['logo' => 'javascript:alert(1)', 'href' => 'javascript:x']);

        $this->assertNull($brand['logo']);
        $this->assertSame('/', $brand['href']);
    }
}
