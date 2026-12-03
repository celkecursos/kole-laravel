{{--
    Photo frame at reading size: blurred background of the photo itself, shadow
    and ring. Between avatar (thumbnail) and the full-screen gallery.

    <x-kole::photo :name="$person->name" :photos="$person->photo_url" />
    <x-kole::photo name="Ana" :photos="[$url1, ['url' => $url2, 'name' => 'profile.jpg', 'size' => 17500]]" size="lg" zoomable />

    `photos`: URL, ['url', 'name', 'size'] or a list mixing both.
    `size`: sm · md · lg; `height`/`width` are escape hatches from the scale (e.g. 13rem).
    `zoomable`: the click opens the gallery (← → page through the list). Not inside another clickable target.
    `index`: which photo of the list shows (default 0).
    Slots: `noPhoto` replaces the initials avatar when there's no photo; `overlay` goes over the image (badge, watermark).
--}}
@props([
    'photos' => null,
    'name' => '',
    'size' => 'md',
    'height' => null,
    'width' => null,
    'zoomable' => false,
    'index' => 0,
    'id' => null,
])
@php
    $size = in_array($size, ['sm', 'md', 'lg'], true) ? $size : 'md';
    $raw = $photos === null ? [] : (is_string($photos) || isset($photos['url']) ? [$photos] : (array) $photos);
    $list = [];
    foreach ($raw as $item) {
        $item = is_string($item) ? ['url' => $item] : (array) $item;
        $url = \Celke\Kole\Url::image($item['url'] ?? null);
        if ($url !== null) {
            $list[] = ['url' => $url, 'thumbnail' => \Celke\Kole\Url::image($item['thumbnail'] ?? null) ?? $url, 'name' => (string) ($item['name'] ?? ''), 'size' => (int) ($item['size'] ?? 0)];
        }
    }
    $total = count($list);
    $index = $total ? max(0, min((int) $index, $total - 1)) : 0;
    $current = $list[$index] ?? null;
    $avatar = ['sm' => '3rem', 'md' => '4.5rem', 'lg' => '6rem'][$size];
    $bytes = function (int $n): string {
        if ($n <= 0) {
            return '';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = min((int) floor(log($n, 1024)), count($units) - 1);

        return \Celke\Kole\Format::number($n / 1024 ** $i, $i ? 1 : 0).' '.$units[$i];
    };
    // the gallery names each photo: its file name, or "Photo n"
    foreach ($list as $i => $f) {
        $list[$i]['label'] = $f['name'] !== '' ? $f['name'] : ($total > 1 ? __('kole::messages.attachment.photoN', ['n' => $i + 1]) : __('kole::messages.attachment.photo'));
    }
    $current = $list[$index] ?? null;
    $dialogId = $id ??'kl-photo-'.\Illuminate\Support\Str::random(8);
    $zoomable = $zoomable && $current;
@endphp
<div {{ $attributes->class(['kl-photo', 'kl-photo--'.$size]) }} {!! \Celke\Kole\Css::attr(['height' => $height, 'width' => $width]) !!}>
    @if (! $current)
        @if (isset($noPhoto) && $noPhoto->isNotEmpty())
            {{ $noPhoto }}
        @else
            <x-kole::avatar :name="$name" tone="dark" format="square" :size="$avatar" />
        @endif
    @else
        {{-- background: the smallest version available, since it gets blurred --}}
        <img class="kl-photo-background" src="{{ $current['thumbnail'] }}" alt="" aria-hidden="true">
        <img class="kl-photo-img" src="{{ $current['thumbnail'] }}" alt="{{ $name !== '' ? __('kole::messages.attachment.photoOf', ['name' => $name]) : __('kole::messages.attachment.photo') }}">
        @if ($zoomable)
            <button type="button" class="kl-photo-zoom" data-kl-open="{{ $dialogId }}" data-kl-gallery-show="{{ $index }}"
                    aria-label="{{ $name !== '' ? __('kole::messages.attachment.enlargePhotoOf', ['name' => $name]) : __('kole::messages.attachment.enlargePhoto') }}">
                <span class="kl-photo-magnifier" aria-hidden="true">{!! \Celke\Kole\Icons::svg('zoom-in') !!}</span>
            </button>
        @endif
    @endif
    @isset($overlay)
        <div class="kl-photo-overlapping">{{ $overlay }}</div>
    @endisset
</div>
@if ($zoomable)
    <x-kole::dialog :id="$dialogId" size="full" icon="paperclip" :title="$current['label']" :subtitle="$bytes($current['size']) ?: ' '"
                    class="kl-dialog-file" data-kl-gallery
                    data-kl-gallery-counter="{{ __('kole::messages.attachment.counter', ['n' => '{n}', 'total' => '{total}']) }}">
        <div class="kl-viewer">
            <div class="kl-viewer-img">
                <div class="kl-viewer-stage">
                    @foreach ($list as $i => $f)
                        <img src="{{ $f['url'] }}" alt="{{ __('kole::messages.attachment.imageOf', ['name' => $f['label']]) }}" draggable="false"
                             data-kl-gallery-item data-kl-gallery-name="{{ $f['label'] }}" data-kl-gallery-size="{{ $bytes($f['size']) }}" @if ($i !== $index) hidden @endif>
                    @endforeach
                </div>
            </div>
        </div>
        @if ($total > 1)
            <x-slot:footer>
                <span class="kl-dialog-file-pos" aria-live="polite" data-kl-gallery-pos>{{ __('kole::messages.attachment.counter', ['n' => $index + 1, 'total' => $total]) }}</span>
                <x-kole::button :label="__('kole::messages.common.previous')" icon="chevron-left" severity="secondary" data-kl-gallery-step="-1" />
                <x-kole::button :label="__('kole::messages.common.next')" icon="chevron-right" icon-position="right" severity="secondary" data-kl-gallery-step="1" />
            </x-slot:footer>
        @endif
    </x-kole::dialog>
@endif
