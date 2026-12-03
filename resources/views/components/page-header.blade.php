{{--
    Page title with breadcrumb and actions.

    <x-kole::page-header title="Usuários" icon="users" breadcrumb>
        <x-slot:actions><x-kole::button href="{{ route('users.create') }}" icon="plus" label="Novo" /></x-slot:actions>
        Optional description text.
    </x-kole::page-header>

    `breadcrumb`: true = automatic path from the menu; a list = automatic + these steps at the end.
    `back`: address of the round back button (arrow) before the icon, as in <x-kole::form back>.
--}}
@props(['title' => '', 'icon' => null, 'category' => null, 'breadcrumb' => false, 'back' => null])
@php $back = $back ? \Celke\Kole\Url::link($back) : null; @endphp
<header {{ $attributes->class(['kl-header']) }}>
    <div class="kl-header-top">
        @if ($back)
            <a class="kl-back" href="{{ $back }}" aria-label="{{ __('kole::messages.common.back') }}" title="{{ __('kole::messages.common.back') }}">{!! \Celke\Kole\Icons::svg('arrow-left') !!}</a>
        @endif
        @if ($icon)
            <span class="kl-header-tile">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
        @endif
        <div class="kl-header-titles">
            @if ($category)
                <p class="kl-header-category">{{ $category }}</p>
            @endif
            <h1 class="kl-header-title">{{ $title }}</h1>
            @if ($breadcrumb)
                <x-kole::breadcrumb class="kl-header-breadcrumb" :extras="is_array($breadcrumb) ? $breadcrumb : []" />
            @endif
        </div>
        @isset($actions)
            <div class="kl-header-actions">{{ $actions }}</div>
        @endisset
    </div>
    @if ($slot->isNotEmpty())
        <div class="kl-header-description">{{ $slot }}</div>
    @endif
</header>
