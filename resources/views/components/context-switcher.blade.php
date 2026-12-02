{{--
    Switches the context of the whole system: personal × company, the group's company, the
    branch (kole-react's ContextSwitcher). Goes in the app-shell's topbar (slot `topbarExtras`) or
    wherever the app wants. Each option is a link: the server switches and comes back.

    <x-kole::context-switcher :value="session('workspace')" :options="[
        ['id' => 'personal', 'name' => 'Minhas finanças', 'description' => 'Pessoal', 'icon' => 'wallet', 'href' => route('workspace', 'personal')],
        ['id' => 'aurora', 'name' => 'Estúdio Aurora', 'description' => 'CNPJ 12.345.678/0001-90', 'color' => 'chart-3', 'href' => route('workspace', 'aurora')],
    ]" :actions="[['id' => 'manage', 'label' => 'Gerenciar empresas', 'icon' => 'settings', 'href' => route('companies.index')]]" />

    Option: id, name, description, icon (without it, the initials), color (primary, success,
    warning, danger, info, chart-1…chart-6 or a CSS color), href. Without href, picking fires
    `kl-select` with the id. `compact`: only the square.
--}}
@props(['options' => [], 'value' => null, 'label' => null, 'actions' => [], 'compact' => false])
@php
    $options = array_values(array_map(fn ($o) => \Celke\Kole\Legacy::keys($o), (array) $options));
    $label ??= __('kole::messages.contextSwitcher.switch');
    $current = collect($options)->firstWhere('id', $value) ?? ($options[0] ?? null);
    $color = function (?string $c): ?string {
        if (! $c) {
            return null;
        }
        if (in_array($c, ['success', 'warning', 'danger', 'info'], true)) {
            return "var(--{$c}-solid)";
        }
        if ($c === 'primary' || preg_match('/^chart-\d$/', $c)) {
            return "var(--{$c})";
        }

        return $c;
    };
    $initials = function (string $name): string {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 1).(count($parts) > 1 ? mb_substr(end($parts), 0, 1) : ''));
    };
    $items = array_merge(
        [['type' => 'title', 'label' => $label]],
        array_map(fn ($o) => ['id' => $o['id'], 'label' => $o['name'], 'extra' => $o['description'] ?? null, 'icon' => $o['icon'] ?? null, 'active' => $o['id'] === ($current['id'] ?? null), 'href' => $o['href'] ?? null], $options),
        $actions ? array_merge([['type' => 'divider']], (array) $actions) : [],
    );
@endphp
@if ($current)
    <x-kole::dropdown-menu {{ $attributes->class(['kl-context', 'kl-context--compact' => $compact]) }} :items="$items" menu-width="15rem">
        <x-slot:trigger>
            <button type="button" class="kl-context-trigger" aria-haspopup="menu" aria-expanded="false" data-kl-dropdown-trigger
                    aria-label="{{ __('kole::messages.contextSwitcher.current', ['label' => $label, 'name' => $current['name'].(! empty($current['description']) ? ', '.$current['description'] : '')]) }}">
                <span class="kl-context-board" aria-hidden="true" {!! \Celke\Kole\Css::attr(['--kl-context-color' => $color($current['color'] ?? null)]) !!}>
                    @if (! empty($current['icon']))
                        {!! \Celke\Kole\Icons::svg($current['icon']) !!}
                    @else
                        {{ $initials($current['name']) }}
                    @endif
                </span>
                <span class="kl-context-texts">
                    <span class="kl-context-name">{{ $current['name'] }}</span>
                    @if (! empty($current['description']))
                        <span class="kl-context-desc">{{ $current['description'] }}</span>
                    @endif
                </span>
                {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-context-arrow') !!}
            </button>
        </x-slot:trigger>
    </x-kole::dropdown-menu>
@endif
