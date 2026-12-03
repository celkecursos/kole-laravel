{{-- kole-react demo/pages/ui/Tooltips.tsx — any element gets a tooltip with data-kl-tooltip --}}
@php
    $directions = [['top', t('pages.tooltips.texts.tooltipTop')], ['right', t('pages.tooltips.texts.tooltipRight')], ['bottom', t('pages.tooltips.texts.tooltipBottom')], ['left', t('pages.tooltips.texts.tooltipLeft')]];
    $colors = [['primary', 'top', 'primary', null], ['secondary', 'right', 'secondary', null], ['warning', 'bottom', 'warning', null], ['info', 'left', 'info', null], ['success', 'top', 'success', null], ['danger', 'bottom', 'danger', null], ['accent', 'top', 'accent', null], ['light', 'top', 'secondary', 'outline'], ['default', 'top', 'dark', null]];
@endphp
<x-layouts.demo :title="t('pages.tooltips.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.tooltips.title')" icon="message-square" breadcrumb />
        <x-block :title="t('pages.tooltips.sections.directions')" :description="t('pages.tooltips.texts.hoverFocusKeyboardIf')">
            <div class="demo-line">
                @foreach ($directions as [$position, $label])
                    <x-kole::button :label="$label" format="rectangle" :data-kl-tooltip="$label" :data-kl-tooltip-position="$position" />
                @endforeach
            </div>
        </x-block>
        <x-block :title="t('pages.tooltips.sections.colors')">
            <div class="demo-line">
                @foreach ($colors as [$color, $position, $severity, $appearance])
                    @php $label = t('pages.tooltips.texts.'.$color); @endphp
                    <x-kole::button :label="$label" :severity="$severity" :appearance="$appearance ?? 'solid'" format="rectangle"
                        :data-kl-tooltip="t('pages.tooltips.texts.tooltip', ['value' => mb_strtolower($label)])" :data-kl-tooltip-position="$position" />
                @endforeach
            </div>
        </x-block>
        <div class="demo-columns-3">
            <x-block :title="t('pages.tooltips.sections.links')">
                <p class="demo-tooltips-text">{{ t('pages.tooltips.texts.hoverOver') }}<a href="#" data-kl-tooltip="{{ t('pages.tooltips.texts.opensDeliveryPolicy') }}">{{ t('pages.tooltips.texts.link') }}</a>{{ t('pages.tooltips.texts.seeTooltip') }}</p>
            </x-block>
            <x-block :title="t('pages.tooltips.sections.icons')" :description="t('pages.tooltips.texts.iconOnlyButtonsTooltip')">
                <div class="demo-line demo-line--center">
                    @foreach ([['house', 'Início', 'primary'], ['mail', 'Mensagens', 'secondary'], ['user-plus', 'Convidar pessoa', 'warning'], ['send', 'Enviar', 'info'], ['ellipsis', 'Mais opções', 'success']] as [$icon, $label, $color])
                        <button type="button" class="demo-tooltips-icon demo-tooltips-icon--{{ $color }}" aria-label="{{ $label }}" data-kl-tooltip="{{ $label }}"><x-kole::icon :name="$icon" /></button>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.tooltips.sections.disabledElement')" :description="t('pages.tooltips.texts.tooltipOpensEvenButton')">
                {{-- a disabled button gets no mouse events: the tooltip goes on a wrapper --}}
                <div><span class="wb-inline" data-kl-tooltip="{{ t('pages.tooltips.texts.disabledButtonTooltip') }}" tabindex="0"><x-kole::button :label="t('pages.tooltips.texts.disabledButton')" format="rectangle" disabled /></span></div>
            </x-block>
            <x-block :title="t('pages.tooltips.sections.images')">
                <div class="demo-line demo-line--center">
                    @foreach ([['Ana Pereira', 'ana', '2rem'], ['Bruno Lima', 'bruno', '2.75rem'], ['Carla Dias', 'carla', '3.5rem']] as [$name, $photo, $size])
                        <button type="button" class="demo-tooltips-avatar" aria-label="{{ $name }}" data-kl-tooltip="{{ $name }}"><x-kole::avatar :name="$name" :photo="'/workbench-assets/img/portrait-'.$photo.'.svg'" :size="$size" /></button>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.tooltips.sections.throughButtonItself')" description="O x-kole::button aceita a prop tooltip (útil nos que têm só ícone).">
                <div class="demo-line">
                    <x-kole::button icon="pencil" :tooltip="t('pages.tooltips.texts.edit')" appearance="soft" format="rectangle" />
                    <x-kole::button icon="copy" :tooltip="t('pages.tooltips.texts.duplicate')" appearance="soft" format="rectangle" />
                    <x-kole::button icon="trash-2" :tooltip="t('pages.tooltips.texts.delete')" severity="danger" appearance="soft" format="rectangle" />
                </div>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
