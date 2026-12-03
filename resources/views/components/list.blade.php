{{--
    Group of stacked items (list group): <x-kole::list label="Atalhos"> <x-kole::list-item …/> </x-kole::list>
    `variant="no-border"`: flush with the container (inside a card). `numbered`: 1, 2, 3…
    `horizontal`: items side by side (true, or from a breakpoint: sm · md · lg · xl).
--}}
@props(['variant' => 'default', 'numbered' => false, 'horizontal' => false, 'label' => null])
@php $tag = $numbered ? 'ol' : 'ul'; @endphp
<{{ $tag }} @if ($label) aria-label="{{ $label }}" @endif {{ $attributes->class([
    'kl-list',
    'kl-list--no-border' => $variant === 'no-border',
    'kl-list--numbered' => $numbered,
    'kl-list--horizontal' => $horizontal === true,
    "kl-list--horizontal-{$horizontal}" => is_string($horizontal) && in_array($horizontal, ['sm', 'md', 'lg', 'xl'], true),
]) }}>{{ $slot }}</{{ $tag }}>
