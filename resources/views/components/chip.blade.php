{{--
    Tag of an applied filter: <x-kole::chip field="Situação" label="Ativo" :remove-href="request()->fullUrlWithoutQuery('status')" />
    `remove-href`: the × becomes a link to the page without that filter.
--}}
@props(['label' => '', 'field' => null, 'removeHref' => null])
<span {{ $attributes->class(['kl-chip']) }}>
    @if ($field)<span class="kl-chip-field">{{ $field }}:</span>@endif
    <span class="kl-chip-label">{{ $label }}</span>
    @if ($removeHref)
        <a class="kl-chip-remove" href="{{ \Celke\Kole\Url::link($removeHref) }}" aria-label="{{ __('kole::messages.filterBar.removeChip', ['name' => ($field ? $field.': ' : '').$label]) }}">{!! \Celke\Kole\Icons::svg('x') !!}</a>
    @endif
</span>
