{{--
    Money amount: R$ 1.234,56 with the sign and color of income/expense, digits of fixed width
    (they line up in a column) and the "hide amounts" of finance apps.

    <x-kole::money :value="$total" />
    <x-kole::money :value="8900" type="income" strong />          +R$ 8.900,00 in green
    <x-kole::money :value="320" currency="USD" type="expense" />  −US$ 320,00 in red

    `type`: income · expense · neutral (stored positive, the type gives the direction) ·
    `colorize`: color by the sign · `currency`: ISO code (BRL, USD, EUR…) · `size`: small · normal ·
    large · accent · `compact` (R$ 1,3 mi) · `cents` · `no-symbol` · `sign` · `strikethrough`.
    Inside <x-kole::amounts>, it obeys the eye button; `hidden` forces hidden/visible.
--}}
@props([
    'value' => 0,
    'currency' => 'BRL',
    'colorize' => null,
    'type' => null,
    'hidden' => null,
    'size' => 'normal',
    'strong' => false,
    'strikethrough' => false,
    'sign' => null,
    'compact' => false,
    'cents' => true,
    'noSymbol' => false,
])
@php
    $value = (float) $value;
    // with a type, the number counts as absolute and the sign comes from the type
    $number = $type === 'expense' ? -abs($value) : ($type === 'income' ? abs($value) : $value);
    $withSign = $sign ?? ($type === 'income');
    $text = \Celke\Kole\Format::currency($number, $withSign, (bool) $compact, (bool) $cents, (bool) $noSymbol, (string) $currency);
    $withColor = $type !== 'neutral' && ($colorize ?? (bool) $type);
    $direction = ! $withColor ? null : ($number > 0 ? 'income' : ($number < 0 ? 'expense' : null));
    $full = $compact ? \Celke\Kole\Format::currency($number, $withSign, false, (bool) $cents, (bool) $noSymbol, (string) $currency) : null;
    $size = in_array($size, ['small', 'normal', 'large', 'accent'], true) ? $size : 'normal';
@endphp
<span {{ $attributes->class([
    'kl-money', "kl-money--{$size}", "kl-money--{$direction}" => $direction, 'kl-money--strong' => $strong,
    'kl-money--strikethrough' => $strikethrough, 'is-hidden' => $hidden === true,
]) }} @if ($hidden !== null) data-kl-money-fixed @endif @if ($full) title="{{ $full }}" @endif><span class="kl-money-value">{{ $text }}</span><span class="kl-money-mask"><span aria-hidden="true">{{ $noSymbol ? '' : \Celke\Kole\Format::symbol((string) $currency).' ' }}••••</span><span class="kl-sr">{{ __('kole::messages.money.hidden') }}</span></span></span>
