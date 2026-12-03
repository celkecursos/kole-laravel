{{--
    Transfer between two lists, available × selected (kole-react's Picklist).

    <x-kole::picklist name="permissions" label="Permissões" :options="$all" :value="$role->permissions->pluck('id')" filter />

    `options`: [value => label] or a list of ['value', 'label']; `value`: the selected values, in
    order (what's not in it stays on the left). Sends name[] in the order of the right list.
    Click marks (Ctrl/⌘ adds), double click moves; keyboard: arrows, Space marks, Enter moves,
    Alt+arrows reorder. Drag and drop also moves and reorders.
--}}
@props([
    'name' => null,
    'label' => null,
    'options' => [],
    'value' => [],
    'sourceLabel' => null,
    'targetLabel' => null,
    'filter' => false,
    'dragdrop' => true,
    'reorder' => true,
    'listHeight' => '15rem',
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'required' => false,
    'disabled' => false,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $labels = [];
    foreach ($options instanceof \Illuminate\Support\Collection ? $options->all() : (array) $options as $k => $o) {
        is_array($o) ? $labels[(string) $o['value']] = (string) $o['label'] : $labels[(string) $k] = (string) $o;
    }
    $current = \Celke\Kole\Field::value($name, $value);
    $current = $current instanceof \Illuminate\Support\Collection ? $current->all() : (array) $current;
    $target = array_values(array_filter(array_map('strval', $current), fn ($v) => isset($labels[$v])));
    $source = array_values(array_diff(array_keys($labels), $target));
    $columns = [
        'source' => [$sourceLabel ?? __('kole::messages.picklist.available'), array_map('strval', $source)],
        'target' => [$targetLabel ?? __('kole::messages.picklist.selected'), $target],
    ];
    $nameAttr = \Celke\Kole\Field::attributeName($name);
@endphp
<x-kole::field :label="$label" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$required" :class="$attributes->get('class')">
    <div id="{{ $id }}" @class(['kl-picklist', 'is-disabled' => $disabled, 'is-invalid' => $error]) data-kl-picklist
         data-name="{{ $nameAttr }}" data-dragdrop="{{ $dragdrop && ! $disabled ? 'true' : 'false' }}" data-reorder="{{ $reorder ? 'true' : 'false' }}"
         @if ($required) data-kl-required @endif
         @if ($error || $warning || $tooltip) aria-describedby="{{ $messageId }}" @endif
         {!! \Celke\Kole\Css::attr(['--kl-picklist-h' => $listHeight]) !!}>
        @foreach ($columns as $side => [$title, $items])
            @if ($side === 'target')
                <div class="kl-picklist-actions">
                    @foreach ([['chevron-right', 'moveSelected', 'source-marked'], ['chevrons-right', 'moveAll', 'source-all'], ['chevron-left', 'returnSelected', 'target-marked'], ['chevrons-left', 'returnAll', 'target-all']] as [$icon, $key, $action])
                        <x-kole::button :icon="$icon" severity="secondary" appearance="outline" :tooltip="__('kole::messages.picklist.'.$key)"
                                        :aria-label="__('kole::messages.picklist.'.$key)" data-kl-picklist-move="{{ $action }}" :disabled="$disabled" />
                    @endforeach
                </div>
            @endif
            <div class="kl-picklist-col" data-side="{{ $side }}">
                <div class="kl-picklist-head">
                    <span id="{{ $id }}-{{ $side }}-t">{{ $title }}</span>
                    <span class="kl-counter" data-kl-picklist-count>{{ count($items) }}</span>
                </div>
                @if ($filter)
                    <div class="kl-picklist-filter">
                        {!! \Celke\Kole\Icons::svg('search') !!}
                        <input class="kl-input kl-input--bare" placeholder="{{ __('kole::messages.common.search') }}" data-kl-picklist-filter
                               aria-label="{{ __('kole::messages.picklist.searchIn', ['name' => $title]) }}" @disabled($disabled)>
                    </div>
                @endif
                <ul id="{{ $id }}-{{ $side }}" role="listbox" aria-multiselectable="true" aria-labelledby="{{ $id }}-{{ $side }}-t"
                    tabindex="{{ $disabled ? -1 : 0 }}" class="kl-picklist-list" @if ($disabled) aria-disabled="true" @endif>
                    @foreach ($items as $v)
                        <li role="option" aria-selected="false" class="kl-picklist-item" data-value="{{ $v }}" @if ($dragdrop && ! $disabled) draggable="true" @endif>
                            @if ($dragdrop && ! $disabled)
                                {!! \Celke\Kole\Icons::svg('menu', 'kl-picklist-handle') !!}
                            @endif
                            <span class="kl-picklist-label">{{ $labels[$v] }}</span>
                        </li>
                    @endforeach
                    <li class="kl-picklist-empty" data-kl-picklist-empty data-none="{{ __('kole::messages.picklist.noItems') }}"
                        data-nothing="{{ __('kole::messages.picklist.nothingFound') }}" @if ($items) hidden @endif>{{ __('kole::messages.picklist.noItems') }}</li>
                </ul>
            </div>
        @endforeach
        <span class="kl-sr" aria-live="polite" data-kl-picklist-live></span>
        <div hidden data-kl-picklist-inputs>
            @foreach ($target as $v)
                <input type="hidden" name="{{ $nameAttr }}[]" value="{{ $v }}">
            @endforeach
        </div>
    </div>
</x-kole::field>
