{{--
    Attachment drop zone, click or drag (kole-react's AttachmentField). Clicking an attachment
    opens it in the full-screen viewer.

    <x-kole::attachment-field name="documents" label="Documentos" accept="image/*,.pdf" :max-size="5 * 1024 * 1024"
                              :value="$order->documents->map->only('name', 'size', 'type', 'url')" />

    New files go in the file input `name[]` (multipart: use it inside <x-kole::form files>).
    The ones already saved (`value`) that stay in the list are sent as `keep[]` (default
    `{name}_keep[]`) with their URL, so the backend knows which ones were removed.
    `multiple` (default: yes): with false a new choice replaces the old one. `maxSize` in bytes
    (0 = no limit). `min`: minimum number of attachments (above zero the field is required).
--}}
@props([
    'name' => 'attachments',
    'label' => null,
    'value' => [],
    'accept' => null,
    'multiple' => true,
    'maxSize' => 0,
    'min' => 0,
    'keep' => null,
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'disabled' => false,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag) ?? \Celke\Kole\Field::error($name.'.*', $bag);
    $files = array_map(fn ($f) => \Celke\Kole\Attachment::normalize($f), $value instanceof \Illuminate\Support\Collection ? $value->all() : (array) $value);
    $attr = \Celke\Kole\Field::attributeName($name);
    $keep ??= ($attr ?? 'attachments').'_keep';
    $dialogId = $id.'-viewer';
@endphp
<x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$min > 0" :class="$attributes->get('class')">
    <div data-kl-attachment data-max-size="{{ (int) $maxSize }}" data-min="{{ (int) $min }}" data-multiple="{{ $multiple ? 'true' : 'false' }}"
         data-keep="{{ $keep }}[]" data-viewer="{{ $dialogId }}"
         data-exceeds="{{ __('kole::messages.attachment.exceeds') }}" data-min-files="{{ __('kole::messages.attachment.minFiles') }}"
         data-and="{{ __('kole::blade.join.and') }}" data-max-label="{{ $maxSize ? \Celke\Kole\Attachment::bytes((int) $maxSize) : '' }}"
         data-remove="{{ __('kole::messages.attachment.removeName') }}" data-view="{{ __('kole::messages.attachment.view') }}">
        <div @class(['kl-attachment-zone', 'is-invalid' => $error, 'is-disabled' => $disabled]) data-kl-attachment-zone>
            {!! \Celke\Kole\Icons::svg('cloud-upload') !!}
            <span><strong>{{ __('kole::messages.attachment.choose') }}</strong> {{ $multiple ? __('kole::messages.attachment.dragMany') : __('kole::messages.attachment.dragOne') }}</span>
            @if ($maxSize > 0)
                <small>{{ __('kole::messages.attachment.maxSize', ['size' => \Celke\Kole\Attachment::bytes((int) $maxSize)]) }}</small>
            @endif
            <input id="{{ $id }}" type="file" class="kl-sr" name="{{ $attr }}{{ $multiple ? '[]' : '' }}" @if ($accept) accept="{{ $accept }}" @endif
                   @if ($multiple) multiple @endif @disabled($disabled) data-kl-attachment-input
                   @if ($error || $warning || $tooltip) aria-describedby="{{ $messageId }}" @endif @if ($error) aria-invalid="true" @endif>
        </div>
        <ul class="kl-attachment-list" data-kl-attachment-list @if (! $files) hidden @endif>
            @foreach ($files as $f)
                <li class="kl-attachment-item" data-file="{{ json_encode($f) }}">
                    <button type="button" class="kl-attachment-open" data-kl-attachment-open title="{{ __('kole::messages.attachment.view', ['name' => $f['name']]) }}">
                        <span class="kl-attachment-thumb">
                            @if (\Celke\Kole\Attachment::kind($f['type'], $f['name']) === 'image' && $f['url'])
                                <img src="{{ $f['thumbnail'] ?? $f['url'] }}" alt="">
                            @else
                                {!! \Celke\Kole\Icons::svg(\Celke\Kole\Attachment::icon($f['type'], $f['name'])) !!}
                            @endif
                        </span>
                        <span class="kl-attachment-text">
                            <span class="kl-attachment-name">{{ $f['name'] }}</span>
                            <span class="kl-attachment-size">{{ \Celke\Kole\Attachment::bytes($f['size']) }}</span>
                        </span>
                    </button>
                    @unless ($disabled)
                        <button type="button" class="kl-row-action kl-row-action--danger" data-kl-attachment-remove
                                aria-label="{{ __('kole::messages.attachment.removeName', ['name' => $f['name']]) }}" title="{{ __('kole::messages.attachment.removeName', ['name' => $f['name']]) }}">
                            {!! \Celke\Kole\Icons::svg('x') !!}
                        </button>
                    @endunless
                    <input type="hidden" name="{{ $keep }}[]" value="{{ $f['url'] ?? $f['name'] }}">
                </li>
            @endforeach
        </ul>
    </div>
    <x-slot:after>
        {{-- what fields.js clones for the files chosen in the session --}}
        <template data-kl-file-icons>
            @foreach (['file', 'file-text', 'file-type', 'file-spreadsheet', 'package', 'image', 'video', 'volume-2', 'download'] as $icon)
                <span data-icon="{{ $icon }}">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
            @endforeach
        </template>
        <template data-kl-viewer-image-tpl>
            <x-kole::file-viewer :file="['name' => 'image.png', 'type' => 'image/png', 'url' => '/kl-image']" />
        </template>
        <x-kole::dialog :id="$dialogId" size="full" icon="paperclip" :title="__('kole::messages.attachment.attachment')" subtitle=" "
                        class="kl-dialog-file" data-kl-attachment-dialog
                        data-kl-gallery-counter="{{ __('kole::messages.attachment.counter', ['n' => '{n}', 'total' => '{total}']) }}">
            <div class="kl-viewer" data-kl-attachment-stage></div>
            <x-slot:footer>
                <span class="kl-dialog-file-pos" aria-live="polite" data-kl-gallery-pos></span>
                <x-kole::button :label="__('kole::messages.common.previous')" icon="chevron-left" severity="secondary" data-kl-attachment-step="-1" />
                <x-kole::button :label="__('kole::messages.common.next')" icon="chevron-right" icon-position="right" severity="secondary" data-kl-attachment-step="1" />
            </x-slot:footer>
        </x-kole::dialog>
    </x-slot:after>
</x-kole::field>
