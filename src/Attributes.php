<?php

namespace Celke\Kole;

use Illuminate\View\ComponentAttributeBag;

/**
 * Attributes built in PHP (an item's `attributes` key, a card's filters…) for a component tag.
 *
 * Laravel's ComponentAttributeBag prints values as they are, only turning `"` into `\"`: it
 * expects what Blade already escaped. A value made in PHP (e.g. json_encode(...) in a data-*)
 * would break the attribute, so text values are escaped here; true/false/null keep their
 * meaning (present, absent).
 */
class Attributes
{
    public static function bag(array $attributes): ComponentAttributeBag
    {
        return new ComponentAttributeBag(array_map(
            fn ($value) => is_string($value) || is_int($value) || is_float($value) ? e((string) $value) : $value,
            $attributes,
        ));
    }
}
