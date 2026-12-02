<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Css;
use Celke\Kole\Format;

/** Batch 1: display components, money and the currency field. */
class DisplayComponentsTest extends TestCase
{
    public function test_css_vars_only_let_plain_values_through(): void
    {
        $this->assertSame('width:12rem;--gir-tam:2rem', Css::vars(['width' => '12rem', '--gir-tam' => '2rem']));
        $this->assertSame('', Css::vars(['background' => 'red']));
        $this->assertSame('', Css::vars(['--x' => 'url(javascript:alert(1))']));
        $this->assertSame('', Css::vars(['--x' => '1px;color:red']));
        $this->assertSame('', Css::vars(['--x' => '"a"']));
        $this->assertSame('', Css::attr(['width' => null]));
        $this->assertSame('data-kl-vars="aspect-ratio:16 / 9"', Css::attr(['aspect-ratio' => '16 / 9']));
    }

    public function test_format_currency_like_kole_react(): void
    {
        $nbsp = "\u{00A0}";
        $this->assertSame("R\${$nbsp}1.234,50", Format::currency(1234.5));
        $this->assertSame("−US\${$nbsp}80,00", Format::currency(-80, currency: 'USD'));
        $this->assertSame("+€{$nbsp}10,00", Format::currency(10, true, currency: 'EUR'));
        $this->assertSame("R\${$nbsp}0,00", Format::currency(-0.001));
        $this->assertSame("R\${$nbsp}1,3 mi", Format::currency(1250000, compact: true));
        $this->assertSame('12,5%', Format::percent(12.5));
        $this->assertSame(1234.56, Format::parseCurrency('1.234,56'));
        $this->assertSame(1234.5, Format::parseCurrency('1234.5'));
        $this->assertNull(Format::parseCurrency(''));
    }

    public function test_money_direction_currency_and_mask(): void
    {
        $html = $this->render('<x-kole::money :value="8900" type="income" strong />');
        $this->assertStringContainsString('kl-money--income', $html);
        $this->assertStringContainsString('+R$', $html);

        $html = $this->render('<x-kole::money :value="320" currency="USD" type="expense" />');
        $this->assertStringContainsString('kl-money--expense', $html);
        $this->assertStringContainsString('−US$', $html);
        $this->assertStringContainsString('US$ ••••', $html);

        $html = $this->render('<x-kole::money :value="89.5" currency="EUR" :hidden="true" />');
        $this->assertStringContainsString('is-hidden', $html);
        $this->assertStringContainsString('data-kl-money-fixed', $html);
        $this->assertStringNotContainsString('kl-money--income', $this->render('<x-kole::money :value="10" type="neutral" />'));
    }

    public function test_amounts_area_and_eye_button(): void
    {
        $html = $this->render('<x-kole::amounts storage-key="saldo" hidden><x-kole::money :value="1" /><x-kole::hide-amounts-button /></x-kole::amounts>');
        $this->assertStringContainsString('data-kl-amounts="saldo"', $html);
        $this->assertStringContainsString('data-kl-amounts-hidden', $html);
        $this->assertStringContainsString('data-kl-amounts-toggle', $html);
        $this->assertStringContainsString('aria-label="Ocultar valores"', $html);
    }

    public function test_currency_field_sends_the_number(): void
    {
        $html = $this->render('<x-kole::currency-field name="price" label="Preço" :value="1250.9" />');
        $this->assertStringContainsString('value="1.250,90"', $html);
        $this->assertStringContainsString('type="hidden" name="price" value="1250.90"', $html);
        $this->assertStringContainsString('data-kl-currency-field', $html);
        $this->assertStringContainsString('>R$</span>', $html);

        $html = $this->render('<x-kole::currency-field name="usd" currency="USD" />');
        $this->assertStringContainsString('>US$</span>', $html);
        $this->assertStringContainsString('name="usd" value=""', $html);

        $this->assertStringContainsString('>€</span>', $this->render('<x-kole::currency-field name="eur" currency="EUR" value="89,5" />'));
        $this->assertStringContainsString('value="89.50"', $this->render('<x-kole::currency-field name="eur" currency="EUR" value="89,5" />'));
    }

    public function test_currency_field_keeps_the_submitted_value(): void
    {
        $this->app['session']->put('_old_input', ['price' => '99.90']);
        $this->app['request']->setLaravelSession($this->app['session.store']);

        $html = $this->render('<x-kole::currency-field name="price" :value="10" />');
        $this->assertStringContainsString('value="99,90"', $html);
        $this->assertStringContainsString('name="price" value="99.90"', $html);
    }

    public function test_sizes_go_through_data_kl_vars_never_style(): void
    {
        $html = $this->render(
            '<x-kole::skeleton width="12rem" /><x-kole::spinner size="3rem" /><x-kole::progress :value="40" :milestones="[50]" />'.
            '<x-kole::image src="/a.png" alt="" ratio="1 / 1" /><x-kole::avatar name="Ana Lima" size="3rem" />'.
            '<x-kole::rating label="Nota" :value="3.5" read-only /><x-kole::stat label="X" :value="1" color="var(--success-solid)" />'
        );
        $this->assertStringNotContainsString('style=', $html);
        $this->assertStringContainsString('data-kl-vars="width:12rem;height:1rem"', $html);
        $this->assertStringContainsString('data-kl-vars="--gir-tam:3rem"', $html);
        $this->assertStringContainsString('data-kl-vars="--prog-pct:40%"', $html);
        $this->assertStringContainsString('data-kl-vars="left:50%"', $html);
        $this->assertStringContainsString('data-kl-vars="--aval-pct:50%"', $html);
        $this->assertStringContainsString('data-kl-vars="--av-size:3rem"', $html);
        $this->assertStringContainsString('data-kl-vars="--ind-cor:var(--success-solid)"', $html);
    }

    public function test_stat_change_and_link(): void
    {
        $html = $this->render('<x-kole::stat label="Pedidos" :value="1284" :change="-3.5" good-change="low" href="/pedidos" />');
        $this->assertStringContainsString('1.284', $html);
        $this->assertStringContainsString('is-good', $html);
        $this->assertStringContainsString('3,50%', $html);
        $this->assertStringContainsString('href="/pedidos"', $html);
    }

    public function test_rating_field_has_radios_and_messages(): void
    {
        $html = $this->render('<x-kole::rating name="nota" label="Atendimento" :value="4" step="0.5" clearable :messages="[\'A\', \'B\', \'C\', \'D\', \'E\']" />');
        $this->assertStringContainsString('data-kl-rating="0.5"', $html);
        $this->assertMatchesRegularExpression('/name="nota" value="4" checked/', $html);
        $this->assertStringContainsString('value="4.5"', $html);
        $this->assertStringContainsString('>D</span>', $html);
        $this->assertStringContainsString('data-kl-rating-clear', $html);
    }

    public function test_list_item_link_and_checkbox(): void
    {
        $html = $this->render('<x-kole::list><x-kole::list-item title="Relatório" icon="file-text" href="/r" active>Hoje</x-kole::list-item><x-kole::list-item checkbox="box" name="n[]" value="email" :checked="true">E-mail</x-kole::list-item></x-kole::list>');
        $this->assertStringContainsString('<ul', $html);
        $this->assertMatchesRegularExpression('#href="/r"\s+aria-current="page"#', $html);
        $this->assertStringContainsString('kl-list-desc', $html);
        $this->assertMatchesRegularExpression('/type="checkbox" class="kl-list-brand"\s+name="n\[\]"\s+value="email" checked/', $html);
    }

    public function test_simple_display_components(): void
    {
        $html = $this->render(
            '<x-kole::details label="CPF" /><x-kole::chip field="Situação" label="Ativo" remove-href="/x" />'.
            '<x-kole::license-plate number="qbx-7h42" uf="sc" /><x-kole::quote author="Autor" source="Livro">Texto</x-kole::quote>'.
            '<x-kole::close-button /><x-kole::collapsible id="f">x</x-kole::collapsible><x-kole::code-block language="php" :code="$snippet" />',
            ['snippet' => 'if ($a < $b) {}']
        );
        $this->assertStringContainsString('kl-details-value">—', $html);
        $this->assertStringContainsString('aria-label="Remover Situação: Ativo"', $html);
        $this->assertStringContainsString('QBX-7H42', $html);
        $this->assertStringContainsString('em <cite>Livro</cite>', $html);
        $this->assertStringContainsString('aria-label="Fechar"', $html);
        $this->assertMatchesRegularExpression('/id="f" class="kl-collapsible"\s+inert/', $html);
        $this->assertStringContainsString('if ($a &lt; $b) {}', $html);
        $this->assertStringContainsString('class="language-php"', $html);
    }

    public function test_domain_fields_and_error_screen(): void
    {
        $html = $this->render('<x-kole::state-field name="uf" label="Estado" value="SC" />');
        $this->assertStringContainsString('SC — Santa Catarina', $html);
        $this->assertMatchesRegularExpression('/value="SC"\s+selected/', $html);
        $this->assertStringContainsString('Jurídica', $this->render('<x-kole::person-type-field name="tipo" label="Tipo" />'));

        $html = $this->render('<x-kole::error-screen code="404" title="Não encontrada" icon="map" brand>Texto</x-kole::error-screen>');
        $this->assertStringContainsString('Sistema Teste', $html);
        $this->assertStringContainsString('Erro 404: ', $html);
    }

    public function test_card_list_empty_and_cells(): void
    {
        $this->assertStringContainsString('Nada aqui', $this->render('<x-kole::card-list :empty="true" empty-title="Nada aqui" />'));
        $html = $this->render('<x-kole::card-list label="Produtos" min-width="18rem"><div>a</div></x-kole::card-list>');
        $this->assertStringContainsString('kl-card-list--cells', $html);
        $this->assertStringContainsString('data-kl-vars="--kl-cards-min:18rem"', $html);
    }

    public function test_photo_frame_gallery_and_fallbacks(): void
    {
        $html = $this->render('<x-kole::photo name="Ana" :photos="$photos" zoomable id="g" />', ['photos' => ['https://x.test/a.jpg', ['url' => 'https://x.test/b.jpg', 'name' => 'perfil.jpg', 'size' => 2048]]]);
        $this->assertStringContainsString('kl-photo kl-photo--md', $html);
        $this->assertStringContainsString('alt="Fotografia de Ana"', $html);
        $this->assertStringContainsString('data-kl-open="g"', $html);
        $this->assertSame(2, substr_count($html, 'data-kl-gallery-item'));
        $this->assertStringContainsString('data-kl-gallery-name="perfil.jpg"', $html);
        $this->assertStringContainsString('data-kl-gallery-step="1"', $html);

        // no photo: initials avatar; javascript: URLs are refused like an empty one
        $html = $this->render('<x-kole::photo name="Bruno Lima" photos="javascript:alert(1)" zoomable />');
        $this->assertStringContainsString('kl-avatar', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringNotContainsString('data-kl-gallery', $html);
    }
}
