<?php

namespace Celke\Kole;

/**
 * Sizes that come from data (a width, a percentage, a color) without an inline `style`,
 * so the page works with a CSP without 'unsafe-inline'. The component prints
 * `data-kl-vars="--name:value;…"` and kole.js applies each custom property through
 * CSSOM (`style.setProperty`), which a CSP doesn't block.
 *
 *     <div class="kl-skeleton" {!! Css::attr(['--kl-w' => $width]) !!}></div>
 *
 * Only custom properties (`--name`), the few layout properties in PROPERTIES and plain values pass: `url(`, `expression(`,
 * quotes, braces, `;` and `\` are refused, so data can't escape the property.
 */
class Css
{
    /** Regular properties a component may set from data (besides `--name`). */
    public const PROPERTIES = ['width', 'height', 'min-width', 'max-width', 'min-height', 'max-height', 'aspect-ratio', 'left'];

    /** `--name:value;…` (empty when nothing is left). */
    public static function vars(array $vars): string
    {
        $out = [];
        foreach ($vars as $name => $value) {
            if ($value === null || $value === '' || $value === false) {
                continue;
            }
            $value = trim((string) $value);
            if (! (preg_match('/^--[a-zA-Z0-9-]+$/', (string) $name) || in_array($name, self::PROPERTIES, true)) || ! self::safe($value)) {
                continue;
            }
            $out[] = $name.':'.$value;
        }

        return implode(';', $out);
    }

    /** The ready `data-kl-vars="…"` attribute (escaped), or `''`. */
    public static function attr(array $vars): string
    {
        $vars = self::vars($vars);

        return $vars === '' ? '' : 'data-kl-vars="'.e($vars).'"';
    }

    /** A plain CSS value: measures, percentages, colors, var(), calc()… */
    public static function safe(string $value): bool
    {
        return strlen($value) <= 200
            && preg_match('/^[a-zA-Z0-9#%.,()\s\/+*-]+$/', $value) === 1
            && ! preg_match('/(url|expression|image|image-set|element|attr)\s*\(/i', $value);
    }
}
