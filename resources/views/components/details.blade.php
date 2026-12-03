{{--
    Label/value pair for view screens: <x-kole::details label="CPF" :value="$person->cpf" />
    The slot replaces `value`; empty shows a dash. `layout="row"`: label on the left.
--}}
@props(['label' => '', 'value' => null, 'layout' => 'column'])
@php $empty = $slot->isEmpty() && ($value === null || $value === ''); @endphp
<div {{ $attributes->class(['kl-details', 'kl-details--row' => $layout === 'row']) }}>
    <span class="kl-details-label">{{ $label }}</span>
    <span class="kl-details-value">@if ($slot->isNotEmpty()){{ $slot }}@elseif ($empty)—@else{{ $value }}@endif</span>
</div>
