{{--
    Icon-only action on a table row (Edit, Remove…). With `href` it becomes a link;
    with `method` (delete, post…) it becomes a <form> with CSRF. `confirm` asks for confirmation.

    <x-kole::row-action icon="pencil" label="Editar" href="{{ route('users.edit', $user) }}" />
    <x-kole::row-action icon="trash-2" label="Remover" severity="danger" method="delete"
        href="{{ route('users.destroy', $user) }}" confirm="O usuário será removido." />

    `confirm-title` and `confirm-label` change the dialog's title and button (default: the action's label).
--}}
@props([
    'icon' => null,
    'label' => '',
    'severity' => 'neutral',
    'href' => null,
    'method' => null,
    'confirm' => null,
    'confirmTitle' => null,
    'confirmLabel' => null,
    'loading' => false,
])
@php
    $severity = in_array($severity, ['neutral', 'primary', 'success', 'warning', 'danger', 'info', 'accent'], true) ? $severity : 'neutral';
    $classes = ['kl-row-action', "kl-row-action--{$severity}" => $severity !== 'neutral'];
    $method = $method ? strtoupper($method) : null;
    $icon = $loading ? \Celke\Kole\Icons::svg('loader-circle', '', true) : \Celke\Kole\Icons::svg($icon);
    $confirmation = $confirm ? ['data-kl-confirm' => $confirm, 'data-kl-confirm-title' => $confirmTitle ?? ($severity === 'danger' ? __('kole::messages.confirm.removeTitle') : __('kole::blade.confirm.title')), 'data-kl-confirm-label' => $confirmLabel ?? $label, 'data-kl-confirm-severity' => $severity === 'neutral' ? 'primary' : $severity] : [];
@endphp
@if ($method && $method !== 'GET' && $href)
    <form class="kl-form-inline" method="POST" action="{{ \Celke\Kole\Url::link($href) }}" @foreach ($confirmation as $k => $v) {{ $k }}="{{ $v }}" @endforeach>
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif
        <button {{ $attributes->class($classes)->merge(['type' => 'submit', 'aria-label' => $label, 'data-kl-tooltip' => $label]) }} @disabled($loading)>{!! $icon !!}</button>
    </form>
@elseif ($href)
    <a {{ $attributes->class($classes)->merge(['href' => \Celke\Kole\Url::link($href), 'aria-label' => $label, 'data-kl-tooltip' => $label, ...$confirmation]) }}>{!! $icon !!}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'button', 'aria-label' => $label, 'data-kl-tooltip' => $label, ...$confirmation]) }} @disabled($loading)>{!! $icon !!}</button>
@endif
