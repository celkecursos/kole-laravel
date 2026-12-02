<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Format;
use Celke\Kole\Http\Middleware\SetLanguage;
use Celke\Kole\Language;
use Celke\Kole\Messages;
use Illuminate\Support\Facades\Route;

/** The components in pt-BR, en and es (the same texts as kole-react) and the language picker. */
class LanguageTest extends TestCase
{
    protected function defineRoutes($router): void
    {
        parent::defineRoutes($router);
        $router->middleware(['web', SetLanguage::class])->get('/language-test', fn () => app()->getLocale());
    }

    public function test_components_follow_the_app_locale(): void
    {
        app()->setLocale('en');
        $html = $this->render('<x-kole::dialog id="d" title="T" /><x-kole::select-field name="s" :options="[]" /><x-kole::password-field name="p" />');
        $this->assertStringContainsString('aria-label="Close"', $html);
        $this->assertStringContainsString('<option value="">Select</option>', $html);
        $this->assertStringContainsString('Password', $html);

        app()->setLocale('es');
        $this->assertStringContainsString('aria-label="Cerrar"', $this->render('<x-kole::dialog id="d" title="T" />'));
    }

    public function test_format_follows_the_language(): void
    {
        $nbsp = "\u{00A0}";
        app()->setLocale('en');
        $this->assertSame('R$1,234.50', Format::currency(1234.5));
        $this->assertSame('−$80.00', Format::currency(-80, currency: 'USD'));
        $this->assertSame('R$1.3M', Format::currency(1250000, compact: true));
        $this->assertSame('Good morning', Format::greeting('2026-11-29 08:00'));
        $this->assertSame('Sunday, November 29, 2026', Format::fullDate('2026-11-29'));

        app()->setLocale('es');
        $this->assertSame("1.234,50{$nbsp}R$", Format::currency(1234.5));

        app()->setLocale('pt_BR');
        $this->assertSame("R\${$nbsp}1.234,50", Format::currency(1234.5));
        $this->assertSame('Domingo, 29 de novembro de 2026', Format::fullDate('2026-11-29'));
    }

    public function test_language_codes(): void
    {
        $this->assertSame('pt-BR', Language::normalize('pt_BR'));
        $this->assertSame('pt-BR', Language::normalize('pt'));
        $this->assertSame('en', Language::normalize('en-US'));
        $this->assertNull(Language::normalize('fr'));
        $this->assertSame('English', Language::name('en'));
        $this->assertSame('Español', Language::name('es'));
        app()->setLocale('pt_BR');
        $this->assertSame('pt-BR', Language::current());
    }

    public function test_picker_lists_the_languages_with_links(): void
    {
        app()->setLocale('pt_BR');
        $html = $this->render('<x-kole::language-picker />');
        $this->assertStringContainsString('aria-label="Idioma: Português"', $html);
        $this->assertStringContainsString('kl-language=en', $html);
        $this->assertStringContainsString('>English<', $html);
        $this->assertStringContainsString('>Español<', $html);
        $this->assertMatchesRegularExpression('/data-kl-language="pt-BR"[^>]*aria-current="true"/', $html);
        $this->assertStringNotContainsString('kl-language', $this->render('<x-kole::language-picker :languages="[\'en\']" />'));
    }

    public function test_app_shell_shows_the_picker_only_with_languages(): void
    {
        $this->assertStringNotContainsString('data-kl-language', $this->render('<x-kole::app-shell>x</x-kole::app-shell>'));
        $this->assertStringContainsString('data-kl-language="es"', $this->render('<x-kole::app-shell :languages="[\'pt-BR\', \'en\', \'es\']">x</x-kole::app-shell>'));
    }

    public function test_middleware_keeps_the_choice_and_sets_the_locale(): void
    {
        $this->get('/language-test?kl-language=en')->assertRedirect(url('/language-test'));
        $this->get('/language-test')->assertSeeText('en');
        $this->get('/language-test?kl-language=es')->assertRedirect();
        $this->get('/language-test')->assertSeeText('es');
        $this->get('/language-test?kl-language=xx')->assertOk();
    }

    public function test_js_texts_go_as_json_in_the_head(): void
    {
        app()->setLocale('en');
        $html = $this->render('<x-kole::initial-theme />');
        $this->assertStringContainsString('<script type="application/json" id="kl-messages">', $html);
        $this->assertSame('Collapse menu', Messages::forJs()['collapseMenu']);
        $this->assertStringContainsString('"darkTheme":"Dark theme"', Messages::json());
    }
}
