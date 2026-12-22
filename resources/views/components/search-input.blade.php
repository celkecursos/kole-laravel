{{--
    Website search box (kole-react's SearchInput): a GET form to `action` (default: the current page)
    with `name` (q). `appearance`: default · accent.

    <x-kole::search-input action="/blog" :hidden="['region' => 'south']" clearable />

    `hidden`: fields sent along with the search (name => value; empty values are left out), e.g. the
    filter already applied on the page. `clearable`: with a term in the field, an × link to the same
    address without the term (the `hidden` fields stay; no JS). `clearLabel`: its accessible name.
--}}
@props([
    'action' => null,
    'name' => 'q',
    'value' => null,
    'placeholder' => null,
    'label' => null,
    'buttonLabel' => null,
    'appearance' => 'default',
    'hidden' => [],
    'clearable' => false,
    'clearLabel' => null,
])
@php
    $id = 'kl-si-'.\Illuminate\Support\Str::random(6);
    $current = (string) ($value ?? request($name));
    $target = $action ? \Celke\Kole\Url::link($action) : request()->url();
    $kept = array_filter((array) $hidden, fn ($v) => filled($v));
@endphp
<form role="search" method="GET" action="{{ $target }}" {{ $attributes->class(['kl-search-input', 'kl-search-input--'.$appearance]) }}>
    @foreach ($kept as $field => $fieldValue)
        <input type="hidden" name="{{ $field }}" value="{{ $fieldValue }}">
    @endforeach
    <label class="kl-sr" for="{{ $id }}">{{ $label ?? $placeholder ?? __('kole::messages.site.search') }}</label>
    {!! \Celke\Kole\Icons::svg('search', 'kl-search-input-icon') !!}
    <input id="{{ $id }}" class="kl-search-input-input" type="search" name="{{ $name }}" value="{{ $current }}" placeholder="{{ $placeholder ?? __('kole::messages.site.search') }}">
    @if ($clearable && $current !== '')
        {{-- link to the page without the term (the hidden fields stay): no JS, no empty q= in the address --}}
        <a class="kl-search-input-clear" href="{{ $target.($kept ? '?'.http_build_query($kept) : '') }}" aria-label="{{ $clearLabel ?? __('kole::messages.site.clearSearch') }}" title="{{ $clearLabel ?? __('kole::messages.site.clearSearch') }}">{!! \Celke\Kole\Icons::svg('x') !!}</a>
    @endif
    <button type="submit" class="kl-search-input-button">{{ $buttonLabel ?? __('kole::messages.common.search') }}</button>
</form>
