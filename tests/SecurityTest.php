<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Facades\Kole;
use Celke\Kole\Icons;
use Celke\Kole\Url;
use Illuminate\Support\Facades\Vite;
use PHPUnit\Framework\Attributes\DataProvider;

class SecurityTest extends TestCase
{
    public static function dangerousUrls(): array
    {
        return [
            ['javascript:alert(1)'],
            ['JaVaScRiPt:alert(1)'],
            ["java\tscript:alert(1)"],
            [" javascript:alert(1)"],
            ["java\0script:alert(1)"],
            ['data:text/html;base64,PHNjcmlwdD5hbGVydCgxKTwvc2NyaXB0Pg=='],
            ['vbscript:msgbox(1)'],
        ];
    }

    #[DataProvider('dangerousUrls')]
    public function test_url_refuses_dangerous_schemes(string $url): void
    {
        $this->assertSame('#', Url::link($url));
        $this->assertNull(Url::image($url));
    }

    public function test_url_accepts_relative_and_safe_schemes(): void
    {
        foreach (['/usuarios', 'usuarios/1', '?page=2', '#secao', 'https://exemplo.com', 'http://exemplo.com/x', 'mailto:a@b.com', 'tel:+5511999999999'] as $url) {
            $this->assertSame($url, Url::link($url));
        }
        $this->assertNull(Url::image('mailto:a@b.com'));
    }

    public function test_menu_item_with_javascript_becomes_empty_anchor(): void
    {
        $html = $this->render('<x-kole::app-shell :nav="$nav" :user="false">x</x-kole::app-shell>', [
            'nav' => [['items' => [['label' => 'Mau', 'href' => 'javascript:alert(1)']]]],
        ]);

        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('href="#"', $html);
    }

    public function test_menu_and_user_texts_are_escaped(): void
    {
        $html = $this->render('<x-kole::app-shell :nav="$nav" :user="$user">x</x-kole::app-shell>', [
            'nav' => [['label' => '<b>Seção</b>', 'items' => [['label' => '<script>alert(1)</script>', 'href' => '/x']]]],
            'user' => ['name' => '"><img src=x onerror=alert(1)>', 'role' => '<i>c</i>', 'photo' => 'javascript:alert(1)'],
        ]);

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringNotContainsString('<b>Seção</b>', $html);
        $this->assertStringNotContainsString('src="javascript:', $html);
    }

    public function test_unknown_icon_renders_nothing(): void
    {
        $this->assertSame('', Icons::svg('"><script>alert(1)</script>'));
        $this->assertSame('', $this->render('<x-kole::icon name="nao-existe" />'));
    }

    public function test_icon_class_is_escaped(): void
    {
        $svg = Icons::svg('save', '" onload="alert(1)');
        $this->assertStringNotContainsString('" onload="', $svg);
    }

    public function test_field_escapes_value_and_name(): void
    {
        $html = $this->render('<x-kole::text-field name="nome" label="Nome" :value="$value" />', ['value' => '"><script>alert(1)</script>']);

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('value="&quot;&gt;&lt;script&gt;', $html);
    }

    public function test_password_never_comes_back_filled(): void
    {
        $this->app['session']->put('_old_input', ['password' => 'segredo123']);
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $html = $this->render('<x-kole::password-field name="password" />');

        $this->assertStringNotContainsString('segredo123', $html);
    }

    public function test_flash_message_is_escaped(): void
    {
        $this->app['session']->put('sucesso', '<img src=x onerror=alert(1)>');
        $html = $this->render('<x-kole::toasts />');

        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);
    }

    public function test_user_menu_with_post_has_csrf(): void
    {
        $this->app['session']->start();
        Kole::userMenu([['label' => 'Sair', 'icon' => 'log-out', 'href' => '/logout', 'method' => 'post']]);
        $html = $this->render('<x-kole::app-shell :nav="[]" :user="[\'nome\' => \'Ana\']">x</x-kole::app-shell>');

        $this->assertMatchesRegularExpression('/method="POST"\s+action="\/logout"/', $html);
        $this->assertStringContainsString('name="_token" value="'.csrf_token().'"', $html);
    }

    public function test_new_tab_link_has_noopener(): void
    {
        $html = $this->render('<x-kole::button href="https://exemplo.com" target="_blank" label="Abrir" />');
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_theme_script_accepts_only_known_values_and_uses_nonce(): void
    {
        config(['kole.tema' => '"><script>alert(1)</script>', 'kole.densidade' => 'x']);
        Vite::useCspNonce('nonce-de-teste');
        $html = $this->render('<x-kole::initial-theme />');

        $this->assertStringContainsString('data-theme="system"', $html);
        $this->assertStringContainsString('data-density="comfortable"', $html);
        $this->assertStringContainsString('nonce="nonce-de-teste"', $html);
        $this->assertStringNotContainsString('alert(1)', $html);
    }

    public function test_script_in_file_mode_is_not_inline(): void
    {
        config(['kole.scripts' => 'file']);
        $html = $this->render('<x-kole::initial-theme />');

        $this->assertMatchesRegularExpression('#<script src="[^"]+/vendor/kole/js/initial-theme\.js" data-theme="system" data-density="comfortable"></script>#', $html);
    }

    public function test_no_component_uses_inline_style_or_handler(): void
    {
        $html = $this->render(<<<'BLADE'
            <x-kole::app-shell :nav="[['items' => [['label' => 'A', 'route' => '/a', 'icon' => 'house'], ['label' => 'G', 'children' => [['label' => 'B', 'route' => '/b']]]]]]" :usuario="['name' => 'Ana Lima']" :notificacoes="[]">
                <x-kole::page-header title="T" trilha />
                <x-kole::form title="F" action="/f" back="/"><x-kole::form-section legend="S" :columns="2"><x-kole::text-field name="a" /><x-kole::select-field name="b" :options="[1 => 'Um']" /><x-kole::textarea-field name="c" maxlength="10" /><x-kole::checkbox-field name="d" label="D" /><x-kole::password-field /></x-kole::form-section></x-kole::form>
                <x-kole::dialog id="d1" title="D">x</x-kole::dialog>
                <x-kole::alert message="m" dismissible /><x-kole::card title="c">x</x-kole::card><x-kole::avatar name="Ana" />
            </x-kole::app-shell>
            BLADE);

        $this->assertDoesNotMatchRegularExpression('/\sstyle=/i', $html);
        $this->assertDoesNotMatchRegularExpression('/\son[a-z]+=/i', $html);
    }
}
