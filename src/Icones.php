<?php

namespace Celke\Kole;

/**
 * Ícones SVG do Lucide pelo nome (https://lucide.dev/icons), os mesmos do
 * kole-react. Só os registrados são desenhados: um nome desconhecido não
 * vira HTML nenhum.
 */
class Icones
{
    /** @var array<string, string>|null nome => conteúdo interno do <svg> */
    private static ?array $icones = null;

    /**
     * Acrescenta ou troca ícones: `Icones::registrar(['rocket' => '<path d="…"/>'])`.
     * O valor é o conteúdo de dentro do <svg> (viewBox 0 0 24 24) e é impresso
     * sem escape: registre só SVG do próprio código, nunca texto do usuário.
     *
     * @param  array<string, string>  $icones
     */
    public static function registrar(array $icones): void
    {
        self::carregar();
        foreach ($icones as $nome => $svg) {
            self::$icones[self::normalizar((string) $nome)] = (string) $svg;
        }
    }

    public static function existe(?string $nome): bool
    {
        return $nome !== null && isset(self::carregar()[self::normalizar($nome)]);
    }

    /** @return list<string> */
    public static function nomes(): array
    {
        return array_keys(self::carregar());
    }

    /**
     * O <svg> pronto, ou `''` se o nome não está registrado.
     */
    public static function svg(?string $nome, string $classe = '', bool $girar = false): string
    {
        if ($nome === null || $nome === '') {
            return '';
        }

        $conteudo = self::carregar()[self::normalizar($nome)] ?? null;
        if ($conteudo === null) {
            return '';
        }

        $classes = trim('lp-ic '.($girar ? 'lp-ic--girar ' : '').$classe);

        return '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none"'
            .' stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"'
            .' class="'.e($classes).'" aria-hidden="true" focusable="false">'.$conteudo.'</svg>';
    }

    /** Volta ao conjunto original (útil em testes). */
    public static function redefinir(): void
    {
        self::$icones = null;
    }

    /** @return array<string, string> */
    private static function carregar(): array
    {
        return self::$icones ??= require __DIR__.'/../resources/icones/lucide.php';
    }

    private static function normalizar(string $nome): string
    {
        return strtolower(trim($nome));
    }
}
