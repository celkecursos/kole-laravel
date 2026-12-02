{{--
    Dropdown menu (kole-react's DropdownMenu): a button that opens a list of actions, or a
    free panel (slot: text, a small form).

    <x-kole::dropdown-menu label="Ações" :items="[
        ['type' => 'title', 'label' => 'Pedido'],
        ['id' => 'duplicate', 'label' => 'Duplicar', 'icon' => 'copy', 'href' => route('orders.duplicate', $order)],
        ['id' => 'print', 'label' => 'Imprimir', 'icon' => 'printer', 'extra' => 'Ctrl P', 'attributes' => ['data-kl-print' => true]],
        ['type' => 'divider'],
        ['id' => 'delete', 'label' => 'Excluir', 'icon' => 'trash-2', 'destructive' => true],
    ]" />

    Items: `type` item (default) · title · divider · text; `href` makes a link; `attributes` go on
    the item (e.g. data-kl-open="dialog-id"); `active`, `disabled`, `destructive`, `extra` (text on
    the right). Picking a button item fires `kl-select` on the menu with the id in `event.detail`.
    `split`: main action (`main-href` or a click handled by the app: event `kl-main`) + arrow.
    `direction`: bottom · top · right · left; `align`: start · center · end; `largeScreenAlign`:
    alignment from 64rem up. `offset`: [along, away] in px; `reference`: trigger · parent (the
    whole menu, e.g. the split group). `closeOn`: always ·
    inside · outside · manual. `dark`, `color`, `noArrow`, `menuWidth`; button props (severity,
    appearance, format, size, shadow) go to the trigger.
--}}
@props([
    'label' => null,
    'icon' => null,
    'tooltip' => null,
    'items' => [],
    'split' => false,
    'mainHref' => null,
    'direction' => 'bottom',
    'align' => 'start',
    'largeScreenAlign' => null,
    'offset' => null,
    'reference' => 'trigger',
    'closeOn' => 'always',
    'dark' => false,
    'color' => null,
    'noArrow' => false,
    'menuWidth' => null,
    'disabled' => false,
    'severity' => 'primary',
    'appearance' => 'solid',
    'format' => 'pill',
    'size' => 'medium',
    'shadow' => null,
    'ariaLabel' => null,
])
@php
    $id = 'kl-dd-'.\Illuminate\Support\Str::random(6);
    $arrows = ['bottom' => 'chevron-down', 'top' => 'chevron-up', 'right' => 'chevron-right', 'left' => 'chevron-left'];
    $direction = isset($arrows[$direction]) ? $direction : 'bottom';
    $isMenu = ! empty($items);
    $name = $ariaLabel ?? $attributes->get('aria-label');
    $button = ['severity' => $severity, 'appearance' => $appearance, 'format' => $format, 'size' => $size];
    $triggerAttrs = [
        'aria-haspopup' => $isMenu ? 'menu' : 'dialog',
        'aria-expanded' => 'false',
        'aria-controls' => $id,
        'data-kl-dropdown-trigger' => true,
    ];
@endphp
<span {{ $attributes->except('aria-label')->class(['kl-dropdown']) }} data-kl-dropdown data-direction="{{ $direction }}" data-align="{{ $align }}"
      data-close-on="{{ $closeOn }}" data-reference="{{ $reference === 'parent' ? 'parent' : 'trigger' }}"
      @if ($largeScreenAlign) data-large-align="{{ $largeScreenAlign }}" @endif @if ($offset) data-offset="{{ implode(',', array_map('intval', (array) $offset)) }}" @endif>
    @if ($split)
        <x-kole::button-group :severity="$severity" :appearance="$appearance" :format="$format" :size="$size" :label="$label">
            @if ($direction === 'left')
                <x-kole::button :icon="$arrows[$direction]" class="kl-dropdown-divider" :aria-label="$name ?? ($label ? __('kole::messages.menu.moreOptionsFor', ['name' => $label]) : __('kole::messages.menu.moreOptions'))" :attributes="new \Illuminate\View\ComponentAttributeBag($triggerAttrs)" :disabled="$disabled" />
            @endif
            <x-kole::button :label="$label" :icon="$icon" :shadow="$shadow" :href="$mainHref" :disabled="$disabled" data-kl-dropdown-main />
            @if ($direction !== 'left')
                <x-kole::button :icon="$arrows[$direction]" class="kl-dropdown-divider" :aria-label="$name ?? ($label ? __('kole::messages.menu.moreOptionsFor', ['name' => $label]) : __('kole::messages.menu.moreOptions'))" :attributes="new \Illuminate\View\ComponentAttributeBag($triggerAttrs)" :disabled="$disabled" />
            @endif
        </x-kole::button-group>
    @elseif (isset($trigger))
        {{-- custom trigger: put data-kl-dropdown-trigger on the button --}}
        {{ $trigger }}
    @else
        @php
            $arrow = $noArrow ? '' : \Celke\Kole\Icons::svg($arrows[$direction], 'kl-dropdown-arrow');
            $content = $label !== null || $arrow !== ''
                ? new \Illuminate\Support\HtmlString(($direction === 'left' ? $arrow : '').e((string) $label).($direction !== 'left' ? $arrow : ''))
                : null;
            $bag = new \Illuminate\View\ComponentAttributeBag($triggerAttrs + array_filter(['aria-label' => $name ?? (! $label ? $tooltip : null)]));
        @endphp
        <x-kole::button :icon="$icon" :tooltip="$tooltip" :severity="$severity" :appearance="$appearance" :format="$format" :size="$size"
                        :shadow="$shadow" :disabled="$disabled" :attributes="$bag">{{ $content }}</x-kole::button>
    @endif
    <div id="{{ $id }}" role="{{ $isMenu ? 'menu' : 'dialog' }}" aria-label="{{ $label ?? $name ?? $tooltip }}" tabindex="-1" hidden data-kl-dropdown-panel
         @class(['kl-dropdown-panel', 'kl-dropdown-panel--dark' => $dark, 'kl-dropdown-panel--colored' => $color, 'kl-dropdown-panel--'.$color => $color && $color !== 'primary'])
         {!! \Celke\Kole\Css::attr(['min-width' => $menuWidth]) !!}>
        @foreach ($items as $item)
            @php
                $item = \Celke\Kole\Legacy::keys($item);
                $type = $item['type'] ?? 'item';
                $extra = new \Illuminate\View\ComponentAttributeBag($item['attributes'] ?? []);
            @endphp
            @if ($type === 'divider')
                <div role="separator" class="kl-dropdown-ln"></div>
            @elseif ($type === 'title')
                <div role="presentation" class="kl-dropdown-title">{{ $item['label'] ?? '' }}</div>
            @elseif ($type === 'text')
                <div role="presentation" class="kl-dropdown-text">{!! \Celke\Kole\Icons::svg($item['icon'] ?? null) !!}{{ $item['label'] ?? '' }}</div>
            @else
                @php
                    $tag = ! empty($item['href']) && empty($item['disabled']) ? 'a' : 'button';
                    $classes = \Illuminate\Support\Arr::toCssClasses(['kl-dropdown-item', 'is-active' => ! empty($item['active']), 'is-destructive' => ! empty($item['destructive'])]);
                @endphp
                <{{ $tag }} role="menuitem" tabindex="-1" class="{{ $classes }}" data-id="{{ $item['id'] ?? $item['label'] ?? '' }}"
                    @if ($tag === 'a') href="{{ \Celke\Kole\Url::link($item['href']) }}" @else type="button" @endif
                    @if (! empty($item['active'])) aria-current="true" @endif @if (! empty($item['disabled'])) aria-disabled="true" @endif {{ $extra }}>
                    {!! \Celke\Kole\Icons::svg($item['icon'] ?? null) !!}
                    <span class="kl-dropdown-label">{{ $item['label'] ?? '' }}</span>
                    @if (! empty($item['extra']))
                        <span class="kl-dropdown-extra">{{ $item['extra'] }}</span>
                    @endif
                </{{ $tag }}>
            @endif
        @endforeach
        {{ $slot }}
    </div>
</span>
