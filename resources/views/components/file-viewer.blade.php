{{--
    Display surface of ONE attachment (kole-react's FileViewer): image (zoom, rotate, drag),
    the browser's PDF, video and audio; anything else gets a "Download" state.

    <x-kole::file-viewer :file="['name' => $doc->name, 'size' => $doc->size, 'type' => $doc->mime, 'url' => $doc->url]" />

    Image keys: + / − zoom, 0 fits, R rotates; double click zooms; drag moves when zoomed.
--}}
@props(['file' => null])
@php
    $f = $file ? \Celke\Kole\Attachment::normalize($file) : null;
    $url = $f['url'] ?? null;
    $kind = $f ? \Celke\Kole\Attachment::kind($f['type'], $f['name']) : 'other';
@endphp
<div {{ $attributes->class(['kl-viewer']) }} data-kl-viewer>
    @if (! $f || ! $url || $kind === 'other')
        <div class="kl-viewer-unavailable">
            <x-kole::empty-state :icon="$f ? \Celke\Kole\Attachment::icon($f['type'], $f['name']) : 'file'"
                                 :title="$url ? __('kole::messages.attachment.previewUnavailable') : __('kole::messages.attachment.fileUnavailable')"
                                 :description="implode(' · ', array_filter([$f['name'] ?? '', ($f['size'] ?? 0) ? \Celke\Kole\Attachment::bytes($f['size']) : '']))">
                @if ($url)
                    <a class="kl-viewer-download" href="{{ $url }}" download="{{ $f['name'] }}" target="_blank" rel="noreferrer">
                        {!! \Celke\Kole\Icons::svg('download') !!}{{ __('kole::blade.viewer.download') }}
                    </a>
                @endif
            </x-kole::empty-state>
        </div>
    @elseif ($kind === 'image')
        <div class="kl-viewer-img" data-kl-viewer-image>
            <div class="kl-viewer-stage" tabindex="0" role="img"
                 aria-label="{{ $f['name'] !== '' ? __('kole::messages.attachment.imageOf', ['name' => $f['name']]) : __('kole::messages.attachment.image') }}">
                <img src="{{ $url }}" alt="" draggable="false">
            </div>
            <div class="kl-viewer-bar" role="toolbar" aria-label="{{ __('kole::messages.attachment.imageControls') }}">
                <x-kole::button icon="zoom-out" severity="secondary" appearance="text" :tooltip="__('kole::messages.attachment.zoomOut')" :aria-label="__('kole::messages.attachment.zoomOut')" data-kl-viewer-action="out" disabled />
                <span class="kl-viewer-zoom" aria-live="polite" data-kl-viewer-zoom>100%</span>
                <x-kole::button icon="zoom-in" severity="secondary" appearance="text" :tooltip="__('kole::messages.attachment.zoomIn')" :aria-label="__('kole::messages.attachment.zoomIn')" data-kl-viewer-action="in" />
                <x-kole::button icon="maximize" severity="secondary" appearance="text" :tooltip="__('kole::messages.attachment.fit')" :aria-label="__('kole::messages.attachment.fit')" data-kl-viewer-action="fit" />
                <x-kole::button icon="refresh-cw" severity="secondary" appearance="text" :tooltip="__('kole::messages.attachment.rotate')" :aria-label="__('kole::messages.attachment.rotate')" data-kl-viewer-action="rotate" />
            </div>
        </div>
    @elseif ($kind === 'pdf')
        <iframe class="kl-viewer-pdf" src="{{ $url }}" title="{{ $f['name'] ?: __('kole::messages.attachment.pdf') }}"></iframe>
    @elseif ($kind === 'video')
        <video class="kl-viewer-video" src="{{ $url }}" controls preload="metadata"><track kind="captions"></video>
    @else
        <div class="kl-viewer-audio">
            {!! \Celke\Kole\Icons::svg('volume-2') !!}
            <span class="kl-viewer-audio-name">{{ $f['name'] }}</span>
            <audio src="{{ $url }}" controls preload="metadata"></audio>
        </div>
    @endif
</div>
