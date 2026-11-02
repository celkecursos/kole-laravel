<?php

namespace Celke\Kole;

/**
 * Filtro de URL para `href`/`src` que vêm de dados (menu, perfil, banco).
 * O Blade escapa o HTML, mas não impede `javascript:alert(1)` num href: este
 * filtro só deixa passar caminhos relativos, âncoras e os esquemas seguros.
 */
class Url
{
    private const ESQUEMAS_LINK = ['http', 'https', 'mailto', 'tel'];

    private const ESQUEMAS_IMAGEM = ['http', 'https'];

    /** URL segura para link, ou `$padrao` (por padrão `#`) se recusada. */
    public static function link(?string $url, string $padrao = '#'): string
    {
        return self::filtrar($url, self::ESQUEMAS_LINK) ?? $padrao;
    }

    /** URL segura para imagem (`src`), ou `null` se recusada. */
    public static function imagem(?string $url): ?string
    {
        return self::filtrar($url, self::ESQUEMAS_IMAGEM);
    }

    /** O caminho da URL (sem domínio, query nem âncora), começando com `/`. */
    public static function caminho(?string $url): ?string
    {
        if ($url === null || $url === '' || str_starts_with($url, '#')) {
            return null;
        }
        $caminho = parse_url($url, PHP_URL_PATH);
        if (! is_string($caminho) || $caminho === '') {
            return '/';
        }

        return '/'.trim($caminho, '/');
    }

    /** @param  list<string>  $esquemas */
    private static function filtrar(?string $url, array $esquemas): ?string
    {
        if ($url === null) {
            return null;
        }
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // o navegador ignora controles e espaços no esquema ("java\tscript:")
        $compacta = preg_replace('/[\x00-\x20\x7F]+/', '', $url) ?? '';
        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $compacta, $m)) {
            return in_array(strtolower($m[1]), $esquemas, true) ? $url : null;
        }

        // sem esquema: relativo (/x, x, ?q, #a) ou "//host" (mesmo esquema da página)
        return $url;
    }
}
