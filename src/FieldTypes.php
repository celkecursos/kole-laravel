<?php

namespace Celke\Kole;

/**
 * The Brazilian field types (same as kole-react's FIELD_TYPES + validators.ts): mask,
 * placeholder and validation. The Blade fields (cpf-field, phone-field…) take the mask and
 * placeholder from here; resources/js/fields.js applies the same mask and rules while typing.
 *
 * Mask wildcards: `0` digit · `A` letter · `S` letter or digit · `*` anything; a list of masks =
 * the first one that fits the typed text wins (landline × mobile).
 */
class FieldTypes
{
    public const TYPES = [
        'cpf' => ['mask' => '000.000.000-00', 'placeholder' => '000.000.000-00', 'inputmode' => 'numeric'],
        'cnpj' => ['mask' => '00.000.000/0000-00', 'placeholder' => '00.000.000/0000-00', 'inputmode' => 'numeric'],
        'cpfCnpj' => ['mask' => ['000.000.000-00', '00.000.000/0000-00'], 'placeholder' => 'fields.cpfCnpjPlaceholder', 'inputmode' => 'numeric'],
        'email' => ['placeholder' => 'fields.emailPlaceholder', 'inputmode' => 'email', 'type' => 'email', 'autocomplete' => 'email', 'icon' => 'mail'],
        'cep' => ['mask' => '00000-000', 'placeholder' => '00000-000', 'inputmode' => 'numeric'],
        'phone' => ['mask' => ['(00) 0000-0000', '(00) 00000-0000'], 'placeholder' => '(00) 00000-0000', 'inputmode' => 'tel', 'type' => 'tel'],
        'licensePlate' => ['mask' => 'AAA0S00', 'placeholder' => 'ABC0A00', 'uppercase' => true],
        'renavam' => ['mask' => '00000000000', 'placeholder' => '00000000000', 'inputmode' => 'numeric'],
        'chassis' => ['mask' => 'SSSSSSSSSSSSSSSSS', 'placeholder' => 'fields.chassisPlaceholder', 'uppercase' => true],
        'cnh' => ['mask' => '00000000000', 'placeholder' => '00000000000', 'inputmode' => 'numeric'],
        'imei' => ['mask' => '000000000000000', 'placeholder' => '000000000000000', 'inputmode' => 'numeric'],
        'time' => ['mask' => '00:00', 'placeholder' => 'HH:mm', 'inputmode' => 'numeric'],
        'date' => ['mask' => '00/00/0000', 'placeholder' => 'dd/mm/aaaa', 'inputmode' => 'numeric'],
        'dateTime' => ['mask' => '00/00/0000 00:00', 'placeholder' => 'dd/mm/aaaa HH:mm', 'inputmode' => 'numeric'],
    ];

    /** @return array{mask?: string|list<string>, placeholder: string, inputmode?: string, type?: string, autocomplete?: string, icon?: string, uppercase?: bool} */
    public static function meta(string $type): array
    {
        $meta = self::TYPES[$type] ?? throw new \InvalidArgumentException("Unknown field type: {$type}");
        // placeholders with words come from the language; format ones (000.000.000-00) stay
        if (str_starts_with($meta['placeholder'], 'fields.')) {
            $meta['placeholder'] = (string) __('kole::messages.'.$meta['placeholder']);
        }

        return $meta;
    }

    /** The phone mask/placeholder restricted to landline (`fixed`) or mobile; null = both. */
    public static function phone(?string $kind): array
    {
        $meta = self::meta('phone');
        if ($kind === 'fixed') {
            return ['mask' => '(00) 0000-0000', 'placeholder' => '(00) 0000-0000'] + $meta;
        }
        if ($kind === 'mobile') {
            return ['mask' => '(00) 00000-0000'] + $meta;
        }

        return $meta;
    }

    public static function applyMask(string $value, string|array $mask): string
    {
        $wild = ['0' => '/\d/', 'A' => '/[a-zA-Z]/', 'S' => '/[a-zA-Z0-9]/', '*' => '/./'];
        $capacity = fn (string $m) => count(array_filter(str_split($m), fn ($c) => isset($wild[$c])));
        $masks = (array) $mask;
        usort($masks, fn ($a, $b) => $capacity($a) <=> $capacity($b));
        $raw = preg_replace('/[^a-zA-Z0-9]/', '', $value);
        $pattern = end($masks);
        foreach ($masks as $m) {
            if ($capacity($m) >= strlen($raw)) {
                $pattern = $m;
                break;
            }
        }
        $out = '';
        $i = 0;
        foreach (str_split($pattern) as $c) {
            if ($i >= strlen($raw)) {
                break;
            }
            if (isset($wild[$c])) {
                while ($i < strlen($raw) && ! preg_match($wild[$c], $raw[$i])) {
                    $i++;
                }
                if ($i >= strlen($raw)) {
                    break;
                }
                $out .= $raw[$i++];
            } else {
                $out .= $c;
            }
        }

        return $out;
    }

    /** Validation message for the type ('' when empty or valid): "incomplete" (still typing) ≠ "invalid". */
    public static function validate(string $type, ?string $value, ?string $phoneKind = null): string
    {
        $v = trim((string) $value);
        if ($v === '') {
            return '';
        }
        $n = strlen(self::digits($v));
        $t = fn (string $key) => (string) __('kole::messages.validation.'.$key);

        return match ($type) {
            'cpf' => $n < 11 ? $t('incompleteCpf') : (self::isCpf($v) ? '' : $t('invalidCpf')),
            'cnpj' => $n < 14 ? $t('incompleteCnpj') : (self::isCnpj($v) ? '' : $t('invalidCnpj')),
            'cpfCnpj' => match (true) {
                $n < 11 => $t('incompleteCpfCnpj'),
                $n === 11 => self::isCpf($v) ? '' : $t('invalidCpf'),
                $n < 14 => $t('incompleteCnpj'),
                default => self::isCnpj($v) ? '' : $t('invalidCnpj'),
            },
            'email' => preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/u', $v) ? '' : $t('invalidEmail'),
            'cep' => $n === 8 ? '' : $t('incompleteCep'),
            'phone' => match ($phoneKind) {
                'fixed' => $n === 10 ? '' : $t('landlinePhone'),
                'mobile' => $n === 11 ? '' : $t('mobilePhone'),
                default => $n === 10 || $n === 11 ? '' : $t('incompletePhone'),
            },
            'licensePlate' => preg_match('/^[A-Z]{3}\d[A-Z0-9]\d{2}$/', strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $v))) ? '' : $t('invalidLicensePlate'),
            'renavam' => $n >= 9 && $n <= 11 && $n === strlen(preg_replace('/\s/', '', $v)) ? '' : $t('renavam'),
            'chassis' => strlen(preg_replace('/\s/', '', $v)) < 17 ? $t('incompleteChassis') : (preg_match('/^[A-HJ-NPR-Z0-9]{17}$/', strtoupper($v)) ? '' : $t('invalidChassis')),
            'cnh' => $n < 11 ? $t('incompleteCnh') : (self::isCnh($v) ? '' : $t('invalidCnh')),
            'imei' => $n < 15 ? $t('incompleteImei') : (self::isImei($v) ? '' : $t('invalidImei')),
            'time' => self::isTime($v) ? '' : $t('invalidTime'),
            'date' => self::isDate($v) ? '' : $t('invalidDate'),
            'dateTime' => self::isDateTime($v) ? '' : $t('invalidDateTime'),
            default => '',
        };
    }

    public static function isCpf(string $v): bool
    {
        $d = self::digits($v);
        if (strlen($d) !== 11 || self::repeated($d)) {
            return false;
        }

        return self::mod11(substr($d, 0, 9), [10, 9, 8, 7, 6, 5, 4, 3, 2]) === (int) $d[9]
            && self::mod11(substr($d, 0, 10), [11, 10, 9, 8, 7, 6, 5, 4, 3, 2]) === (int) $d[10];
    }

    public static function isCnpj(string $v): bool
    {
        $d = self::digits($v);
        if (strlen($d) !== 14 || self::repeated($d)) {
            return false;
        }

        return self::mod11(substr($d, 0, 12), [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]) === (int) $d[12]
            && self::mod11(substr($d, 0, 13), [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]) === (int) $d[13];
    }

    /** CNH: 9 digits + 2 check digits (DENATRAN). */
    public static function isCnh(string $v): bool
    {
        $d = self::digits($v);
        if (strlen($d) !== 11 || self::repeated($d)) {
            return false;
        }
        $sum = 0;
        for ($i = 0, $w = 9; $i < 9; $i++, $w--) {
            $sum += (int) $d[$i] * $w;
        }
        $dv1 = $sum % 11;
        $shift = 0;
        if ($dv1 >= 10) {
            $dv1 = 0;
            $shift = 2;
        }
        $sum = 0;
        for ($i = 0, $w = 1; $i < 9; $i++, $w++) {
            $sum += (int) $d[$i] * $w;
        }
        $rest = $sum % 11;
        $dv2 = $rest >= 10 ? 0 : $rest - $shift;
        if ($dv2 < 0) {
            $dv2 += 11;
        }
        if ($dv2 >= 10) {
            $dv2 = 0;
        }

        return $dv1 === (int) $d[9] && $dv2 === (int) $d[10];
    }

    /** IMEI: 15 digits, Luhn. */
    public static function isImei(string $v): bool
    {
        $d = self::digits($v);
        if (strlen($d) !== 15 || self::repeated($d)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 15; $i++) {
            $n = (int) $d[$i];
            if ($i % 2 === 1) {
                $n *= 2;
                if ($n > 9) {
                    $n -= 9;
                }
            }
            $sum += $n;
        }

        return $sum % 10 === 0;
    }

    public static function isTime(string $v): bool
    {
        return (bool) preg_match('/^(\d{2}):(\d{2})$/', trim($v), $m) && (int) $m[1] <= 23 && (int) $m[2] <= 59;
    }

    public static function isDate(string $v): bool
    {
        return (bool) preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', trim($v), $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3]);
    }

    public static function isDateTime(string $v): bool
    {
        $parts = preg_split('/\s+/', trim($v));

        return count($parts) === 2 && self::isDate($parts[0]) && self::isTime($parts[1]);
    }

    private static function digits(string $v): string
    {
        return preg_replace('/\D/', '', $v);
    }

    private static function repeated(string $d): bool
    {
        return (bool) preg_match('/^(\d)\1*$/', $d);
    }

    private static function mod11(string $base, array $weights): int
    {
        $sum = 0;
        foreach (str_split($base) as $i => $c) {
            $sum += (int) $c * $weights[$i];
        }
        $rest = $sum % 11;

        return $rest < 2 ? 0 : 11 - $rest;
    }
}
