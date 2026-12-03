{{--
    Page title with breadcrumb and actions.

    <x-kole::page-header title="Usuários" icon="users" breadcrumb>
        <x-slot:actions><x-kole::button href="{{ route('users.create') }}" icon="plus" label="Novo" /></x-slot:actions>
        Optional description text.
    </x-kole::page-header>

    `breadcrumb`: true = automatic path from the menu; a list = automatic + these steps at the end.
--}}
@props(['title' => '', 'icon' => null, 'category' => null, 'breadcrumb' => false])
<header {{ $attributes->class(['kl-header']) }}>
    <div class="kl-header-top">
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
