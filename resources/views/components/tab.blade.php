{{-- Panel of a tab: <x-kole::tab value="general">…</x-kole::tab>, inside <x-kole::tabs>. --}}
@aware(['active' => null, 'id' => null, 'tabs' => []])
@props(['value'])
@php
    $first = \Celke\Kole\Legacy::keys(collect($tabs)->first() ?? []);
    $current = $active ?? ($first['value'] ?? null);
@endphp
<div role="tabpanel" id="{{ $id }}-panel-{{ $value }}" aria-labelledby="{{ $id }}-tab-{{ $value }}" {{ $attributes->class(['kl-tabs-panel']) }}
     data-kl-tab-panel="{{ $value }}" @if ((string) $value !== (string) $current) hidden @endif>
    {{ $slot }}
</div>
