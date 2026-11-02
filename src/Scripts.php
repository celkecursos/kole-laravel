<?php

namespace Celke\Kole;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;

/**
 * Os scripts que precisam rodar antes da primeira pintura (tema e estado da
 * sidebar). Dois modos, em `config('kole.scripts')`:
 *
 * - `inline` (padrão): o conteúdo vai dentro do <script>, com o nonce do
 *   `Vite::useCspNonce()` quando o app usa CSP com nonce;
 * - `arquivo`: <script src> para public/vendor/kole/js (depois do
 *   `vendor:publish --tag=kole-assets`), para CSP `script-src 'self'` sem nonce.
 *
 * O conteúdo é sempre o dos arquivos do pacote, nunca dado do usuário.
 */
class Scripts
{
    private const TEMAS = ['sistema', 'claro', 'escuro'];

    private const DENSIDADES = ['compacta', 'confortavel', 'espacosa'];

    /** @var array<string, string> */
    private static array $cache = [];

    public static function tema(?string $tema = null, ?string $densidade = null): HtmlString
    {
        $tema = in_array($tema, self::TEMAS, true) ? $tema : self::padrao('kole.tema', self::TEMAS, 'sistema');
        $densidade = in_array($densidade, self::DENSIDADES, true)
            ? $densidade
            : self::padrao('kole.densidade', self::DENSIDADES, 'confortavel');

        return self::script('tema-inicial.js', ['data-tema' => $tema, 'data-densidade' => $densidade]);
    }

    public static function estrutura(): HtmlString
    {
        return self::script('estrutura-inicial.js');
    }

    /** @param  array<string, string>  $dados */
    private static function script(string $arquivo, array $dados = []): HtmlString
    {
        $atributos = '';
        foreach ($dados as $nome => $valor) {
            $atributos .= ' '.$nome.'="'.e($valor).'"';
        }

        if (config('kole.scripts', 'inline') === 'arquivo') {
            return new HtmlString('<script src="'.e(asset('vendor/kole/js/'.$arquivo)).'"'.$atributos.'></script>');
        }

        $nonce = Vite::cspNonce();
        if ($nonce) {
            $atributos .= ' nonce="'.e($nonce).'"';
        }
        // sem o comentário do topo: não precisa ir para cada página
        $conteudo = self::$cache[$arquivo] ??= trim((string) preg_replace('#^\s*/\*.*?\*/\s*#s', '', (string) file_get_contents(__DIR__.'/../resources/js/'.$arquivo)));

        return new HtmlString('<script'.$atributos.'>'.$conteudo.'</script>');
    }

    /** @param  list<string>  $validos */
    private static function padrao(string $chave, array $validos, string $padrao): string
    {
        $valor = config($chave);

        return in_array($valor, $validos, true) ? $valor : $padrao;
    }
}
