{{--
    kole button. With `href` it becomes a link (<a>) with the same look.

    <x-kole::button label="Salvar" icon="save" type="submit" />
    <x-kole::button href="{{ route('users.create') }}" icon="plus">Novo usuário</x-kole::button>
    <x-kole::button icon="trash-2" severity="danger" appearance="text" tooltip="Remover" />
--}}
@props([
    'label' => null,
    'icon' => null,
    'iconPosition' => 'left',
    'severity' => 'primary',
    'appearance' => 'solid',
    'loading' => false,
    'block' => false,
    'format' => 'pill',
    'size' => 'medium',
    'shadow' => null,
    'highlightedIcon' => false,
    'pressed' => null,
    'tooltip' => null,
    'href' => null,
    'type' => 'button',
])
@php
    $text = $slot->isNotEmpty() ? $slot : $label;
    $iconOnly = ($text === null || $text === '') && $icon;
    $severity = in_array($severity, ['primary', 'secondary', 'success', 'warning', 'danger', 'info', 'accent', 'dark'], true) ? $severity : 'primary';
    $appearance = in_array($appearance, ['solid', 'outline', 'text', 'soft', 'gradient', 'ghost'], true) ? $appearance : 'solid';
    $classes = [
        'kl-btn',
        "kl-btn--{$appearance}",
        "kl-btn--{$severity}" => $severity !== 'primary',
        'kl-btn--icon' => $iconOnly,
        'kl-btn--icon-right' => $iconPosition === 'right',
        'kl-btn--block' => $block,
        'kl-btn--rectangle' => $format === 'rectangle',
        "kl-btn--{$size}" => in_array($size, ['small', 'large'], true),
        "kl-btn--shadow-{$shadow}" => in_array($shadow, ['small', 'medium', 'large', 'raised'], true),
        'kl-btn--icon-highlighted' => $highlightedIcon && ! $iconOnly,
        'is-pressed' => $pressed,
    ];
    $iconHtml = $loading ? \Celke\Kole\Icons::svg('loader-circle', '', true) : \Celke\Kole\Icons::svg($icon);
    $common = [
        'aria-label' => $iconOnly ? ($attributes->get('aria-label') ?? $tooltip) : $attributes->get('aria-label'),
        'data-kl-tooltip' => $tooltip,
        'aria-busy' => $loading ? 'true' : null,
        'aria-disabled' => $loading ? 'true' : null,
        'aria-pressed' => $pressed === null ? null : ($pressed ? 'true' : 'false'),
    ];
@endphp
@if ($href !== null)
    @php $newTab = $attributes->get('target') === '_blank'; @endphp
    <a {{ $attributes->class($classes)->merge(array_filter($common, fn ($v) => $v !== null))->merge(['href' => \Celke\Kole\Url::link($href)]) }}
       @if ($newTab && ! $attributes->has('rel')) rel="noopener noreferrer" @endif>
@else
    <button {{ $attributes->class($classes)->merge(array_filter($common, fn ($v) => $v !== null))->merge(['type' => $type]) }}>
@endif
    @if ($highlightedIcon && ! $iconOnly && $iconHtml !== '')
        <span class="kl-btn-segment">{!! $iconHtml !!}</span>
    @else
        {!! $iconHtml !!}
    @endif
    @if (! $iconOnly && $text !== null && $text !== '')
        <span class="kl-btn-label">{{ $text }}</span>
    @endif
@if ($href !== null)
    </a>
@else
    </button>
@endif
