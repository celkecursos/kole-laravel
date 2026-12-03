<?php

namespace Celke\Kole;

/** Brazilian lists used by the domain fields (the same as kole-react's `BR_STATES` and `PERSON_TYPES`). */
class Domain
{
    /** State abbreviation => name. */
    public const BR_STATES = [
        'AC' => 'Acre', 'AL' => 'Alagoas', 'AM' => 'Amazonas', 'AP' => 'Amapá', 'BA' => 'Bahia', 'CE' => 'Ceará',
        'DF' => 'Distrito Federal', 'ES' => 'Espírito Santo', 'GO' => 'Goiás', 'MA' => 'Maranhão', 'MG' => 'Minas Gerais',
        'MS' => 'Mato Grosso do Sul', 'MT' => 'Mato Grosso', 'PA' => 'Pará', 'PB' => 'Paraíba', 'PE' => 'Pernambuco',
        'PI' => 'Piauí', 'PR' => 'Paraná', 'RJ' => 'Rio de Janeiro', 'RN' => 'Rio Grande do Norte', 'RO' => 'Rondônia',
        'RR' => 'Roraima', 'RS' => 'Rio Grande do Sul', 'SC' => 'Santa Catarina', 'SE' => 'Sergipe', 'SP' => 'São Paulo',
        'TO' => 'Tocantins',
    ];

    /** Individual (F) or legal entity (J). */
    public const PERSON_TYPES = ['F' => 'Física', 'J' => 'Jurídica'];

    /** Options for a select: `abbr` = "PR" · `full` = "PR — Paraná". */
    public static function stateOptions(string $display = 'full'): array
    {
        $out = [];
        foreach (self::BR_STATES as $uf => $name) {
            $out[$uf] = $display === 'abbr' ? $uf : "{$uf} — {$name}";
        }

        return $out;
    }
}
