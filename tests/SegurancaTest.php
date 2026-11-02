<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Facades\Kole;
use Celke\Kole\Icones;
use Celke\Kole\Url;
use Illuminate\Support\Facades\Vite;
use PHPUnit\Framework\Attributes\DataProvider;

class SegurancaTest extends TestCase
{
    public static function urlsPerigosas(): array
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

    #[DataProvider('urlsPerigosas')]
    public function test_url_recusa_esquemas_perigosos(string $url): void
    {
        $this->assertSame('#', Url::link($url));
        $this->assertNull(Url::imagem($url));
    }

    public function test_url_aceita_relativas_e_esquemas_seguros(): void
    {
        foreach (['/usuarios', 'usuarios/1', '?page=2', '#secao', 'https://exemplo.com', 'http://exemplo.com/x', 'mailto:a@b.com', 'tel:+5511999999999'] as $url) {
            $this->assertSame($url, Url::link($url));
        }
        $this->assertNull(Url::imagem('mailto:a@b.com'));
    }

    public function test_item_de_menu_com_javascript_vira_ancora_vazia(): void
    {
        $html = $this->renderizar('<x-kole::estrutura :nav="$nav" :usuario="false">x</x-kole::estrutura>', [
            'nav' => [['itens' => [['rotulo' => 'Mau', 'rota' => 'javascript:alert(1)']]]],
        ]);

        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('href="#"', $html);
    }

    public function test_textos_do_menu_e_do_usuario_sao_escapados(): void
    {
        $html = $this->renderizar('<x-kole::estrutura :nav="$nav" :usuario="$usuario">x</x-kole::estrutura>', [
            'nav' => [['rotulo' => '<b>Seção</b>', 'itens' => [['rotulo' => '<script>alert(1)</script>', 'rota' => '/x']]]],
            'usuario' => ['nome' => '"><img src=x onerror=alert(1)>', 'cargo' => '<i>c</i>', 'foto' => 'javascript:alert(1)'],
        ]);

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringNotContainsString('<b>Seção</b>', $html);
        $this->assertStringNotContainsString('src="javascript:', $html);
    }

    public function test_icone_desconhecido_nao_gera_html(): void
    {
        $this->assertSame('', Icones::svg('"><script>alert(1)</script>'));
        $this->assertSame('', $this->renderizar('<x-kole::icone nome="nao-existe" />'));
    }

    public function test_classe_do_icone_e_escapada(): void
    {
        $svg = Icones::svg('save', '" onload="alert(1)');
        $this->assertStringNotContainsString('" onload="', $svg);
    }

    public function test_campo_escapa_valor_e_nome(): void
    {
        $html = $this->renderizar('<x-kole::campo-texto nome="nome" rotulo="Nome" :valor="$valor" />', ['valor' => '"><script>alert(1)</script>']);

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('value="&quot;&gt;&lt;script&gt;', $html);
    }

    public function test_senha_nunca_volta_preenchida(): void
    {
        $this->app['session']->put('_old_input', ['password' => 'segredo123']);
        $this->app['request']->setLaravelSession($this->app['session.store']);
        $html = $this->renderizar('<x-kole::campo-senha nome="password" />');

        $this->assertStringNotContainsString('segredo123', $html);
    }

    public function test_mensagem_flash_e_escapada(): void
    {
        $this->app['session']->put('sucesso', '<img src=x onerror=alert(1)>');
        $html = $this->renderizar('<x-kole::toasts />');

        $this->assertStringNotContainsString('<img src=x', $html);
        $this->assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);
    }

    public function test_menu_do_usuario_com_post_leva_csrf(): void
    {
        $this->app['session']->start();
        Kole::menuUsuario([['rotulo' => 'Sair', 'icone' => 'log-out', 'href' => '/logout', 'metodo' => 'post']]);
        $html = $this->renderizar('<x-kole::estrutura :nav="[]" :usuario="[\'nome\' => \'Ana\']">x</x-kole::estrutura>');

        $this->assertMatchesRegularExpression('/method="POST"\s+action="\/logout"/', $html);
        $this->assertStringContainsString('name="_token" value="'.csrf_token().'"', $html);
    }

    public function test_link_em_nova_aba_leva_noopener(): void
    {
        $html = $this->renderizar('<x-kole::botao href="https://exemplo.com" target="_blank" rotulo="Abrir" />');
        $this->assertStringContainsString('rel="noopener noreferrer"', $html);
    }

    public function test_script_de_tema_aceita_so_valores_conhecidos_e_usa_nonce(): void
    {
        config(['kole.tema' => '"><script>alert(1)</script>', 'kole.densidade' => 'x']);
        Vite::useCspNonce('nonce-de-teste');
        $html = $this->renderizar('<x-kole::tema-inicial />');

        $this->assertStringContainsString('data-tema="sistema"', $html);
        $this->assertStringContainsString('data-densidade="confortavel"', $html);
        $this->assertStringContainsString('nonce="nonce-de-teste"', $html);
        $this->assertStringNotContainsString('alert(1)', $html);
    }

    public function test_script_em_modo_arquivo_nao_e_inline(): void
    {
        config(['kole.scripts' => 'arquivo']);
        $html = $this->renderizar('<x-kole::tema-inicial />');

        $this->assertMatchesRegularExpression('#<script src="[^"]+/vendor/kole/js/tema-inicial\.js" data-tema="sistema" data-densidade="confortavel"></script>#', $html);
    }

    public function test_nenhum_componente_usa_style_nem_handler_inline(): void
    {
        $html = $this->renderizar(<<<'BLADE'
            <x-kole::estrutura :nav="[['itens' => [['rotulo' => 'A', 'rota' => '/a', 'icone' => 'house'], ['rotulo' => 'G', 'filhos' => [['rotulo' => 'B', 'rota' => '/b']]]]]]" :usuario="['nome' => 'Ana Lima']" :notificacoes="[]">
                <x-kole::cabecalho-pagina titulo="T" trilha />
                <x-kole::form titulo="F" action="/f" voltar="/"><x-kole::form-secao legenda="S" :colunas="2"><x-kole::campo-texto nome="a" /><x-kole::campo-select nome="b" :opcoes="[1 => 'Um']" /><x-kole::campo-textarea nome="c" maxlength="10" /><x-kole::campo-marcacao nome="d" rotulo="D" /><x-kole::campo-senha /></x-kole::form-secao></x-kole::form>
                <x-kole::dialogo id="d1" titulo="D">x</x-kole::dialogo>
                <x-kole::alerta mensagem="m" dispensavel /><x-kole::card titulo="c">x</x-kole::card><x-kole::avatar nome="Ana" />
            </x-kole::estrutura>
            BLADE);

        $this->assertDoesNotMatchRegularExpression('/\sstyle=/i', $html);
        $this->assertDoesNotMatchRegularExpression('/\son[a-z]+=/i', $html);
    }
}
