{{-- Website search box (kole-react's SearchInput): a GET form to `action` (default: the current page) with `name` (q). Without `action`… the same page. `appearance`: default · hero. --}}
@props(['action' => null, 'name' => 'q', 'value' => null, 'placeholder' => null, 'label' => null, 'buttonLabel' => null, 'appearance' => 'default'])
@php $id = 'kl-si-'.\Illuminate\Support\Str::random(6); @endphp
<form role="search" method="GET" action="{{ $action ? \Celke\Kole\Url::link($action) : request()->url() }}" {{ $attributes->class(['kl-search-input', 'kl-search-input--'.$appearance]) }}>
    <label class="kl-sr" for="{{ $id }}">{{ $label ?? $placeholder ?? __('kole::messages.site.search') }}</label>
    {!! \Celke\Kole\Icons::svg('search', 'kl-search-input-icon') !!}
    <input id="{{ $id }}" class="kl-search-input-input" type="search" name="{{ $name }}" value="{{ $value ?? request($name) }}" placeholder="{{ $placeholder ?? __('kole::messages.site.search') }}">
    <button type="submit" class="kl-search-input-button">{{ $buttonLabel ?? __('kole::messages.common.search') }}</button>
</form>
