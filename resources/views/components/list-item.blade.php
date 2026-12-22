{{--
    <x-kole::list> item. Static, link (`href`) or selection (`checkbox="box"|"radio"` with `name`,
    `value` and `checked`, sent with the form).

    <x-kole::list-item icon="file-text" title="Relatório mensal" href="{{ route('reports.show', 1) }}">Gerado hoje</x-kole::list-item>
    <x-kole::list-item checkbox="box" name="notify[]" value="email" :checked="true">Por e-mail</x-kole::list-item>

    `linkAttributes`: extra attributes on the <a> of a link item, e.g.
    :link-attributes="['rel' => 'sponsored nofollow', 'target' => '_blank']" (the <li> keeps the others).

    `title`: bold line above the content. `icon` (or slot `start`: avatar, tile…) on the left; slot `end`
    on the right (badge, count, date). `active`, `disabled`, `color` (light tone) + `solid`.
--}}
@props([
    'title' => null,
    'icon' => null,
    'active' => false,
    'disabled' => false,
    'color' => null,
    'solid' => false,
    'href' => null,
    'checkbox' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'linkAttributes' => [],
])
@php
    $color = in_array($color, ['primary', 'secondary', 'success', 'warning', 'danger', 'info', 'accent', 'dark'], true) ? $color : null;
    $hasStart = isset($start) && $start->isNotEmpty();
    $hasEnd = isset($end) && $end->isNotEmpty();
    $link = $href && ! $disabled && ! $checkbox;
@endphp
<li {{ $attributes->class([
    'kl-list-item', "kl-list-item--{$color}" => $color, 'kl-list-item--solid' => $color && $solid,
    'is-active' => $active, 'is-disabled' => $disabled,
]) }} @if ($active && ! $link) aria-current="true" @endif @if ($disabled && ! $checkbox && ! $href) aria-disabled="true" @endif>
    @if ($checkbox)
        <label class="kl-list-body kl-list-body--action">
    @elseif ($link)
        <a class="kl-list-body kl-list-body--action" href="{{ \Celke\Kole\Url::link($href) }}" @if ($active) aria-current="page" @endif {{ \Celke\Kole\Attributes::bag((array) $linkAttributes) }}>
    @else
        <div class="kl-list-body">
    @endif
        @if ($checkbox)
            <input type="{{ $checkbox === 'radio' ? 'radio' : 'checkbox' }}" class="kl-list-brand" @if ($name) name="{{ $name }}" @endif value="{{ $value }}" @checked($checked) @disabled($disabled)>
        @endif
        @if ($hasStart)
            <span class="kl-list-start">{{ $start }}</span>
        @elseif ($icon)
            <span class="kl-list-start">{!! \Celke\Kole\Icons::svg($icon, 'kl-list-icon') !!}</span>
        @endif
        <span class="kl-list-middle">
            @if ($title)<span class="kl-list-title">{{ $title }}</span>@endif
            @if ($slot->isNotEmpty())<span class="{{ $title ? 'kl-list-desc' : 'kl-list-text' }}">{{ $slot }}</span>@endif
        </span>
        @if ($hasEnd)<span class="kl-list-end">{{ $end }}</span>@endif
    @if ($checkbox)
        </label>
    @elseif ($link)
        </a>
    @else
        </div>
    @endif
</li>
