<?php

namespace Celke\Kole;

use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;

/**
 * Liga os campos ao formulário do Laravel: `nome="endereco.cidade"` vira o
 * atributo `endereco[cidade]`, o valor vem do `old()` (depois de um erro de
 * validação) ou do padrão, e o erro vem do `$errors` da sessão.
 */
class Campo
{
    /** `endereco.cidade` → `endereco[cidade]` (aceita também o formato com colchetes). */
    public static function atributoNome(?string $nome): ?string
    {
        if ($nome === null || $nome === '' || ! str_contains($nome, '.')) {
            return $nome;
        }
        $partes = explode('.', $nome);

        return array_shift($partes).implode('', array_map(fn ($p) => '['.$p.']', $partes));
    }

    /** `endereco[cidade]` ou `itens[]` → `endereco.cidade` / `itens` (chave do old() e do $errors). */
    public static function chave(?string $nome): ?string
    {
        if ($nome === null) {
            return null;
        }

        return trim(str_replace(['[]', '[', ']'], ['', '.', ''], $nome), '.');
    }

    public static function id(?string $id, ?string $nome): string
    {
        if ($id) {
            return $id;
        }
        if ($nome) {
            return 'campo-'.Str::slug(str_replace(['.', '[', ']'], '-', $nome));
        }

        return 'campo-'.Str::random(8);
    }

    /** Valor do campo: o enviado (old) vence o padrão. */
    public static function valor(?string $nome, mixed $padrao = null): mixed
    {
        $chave = self::chave($nome);
        if ($chave === null || $chave === '' || ! app()->bound('session.store')) {
            return $padrao;
        }

        return old($chave, $padrao);
    }

    /** Primeiro erro de validação do campo (ou `null`). */
    public static function erro(?string $nome, string $bag = 'default'): ?string
    {
        $chave = self::chave($nome);
        if (! $chave || ! app()->bound('session.store')) {
            return null;
        }
        $erros = session('errors');
        if (! $erros instanceof ViewErrorBag) {
            return null;
        }

        return $erros->getBag($bag)->first($chave) ?: null;
    }

    /** Houve envio com erro (old existe)? Diferencia "desmarcado" de "nunca enviado" no checkbox. */
    public static function enviado(): bool
    {
        return app()->bound('session.store') && session()->hasOldInput();
    }
}
