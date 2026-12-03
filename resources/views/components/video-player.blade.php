{{--
    Video player on the browser's own <video> (same as kole-react's VideoPlayer): play,
    timeline, volume, speed, captions, picture-in-picture and full screen, with keyboard
    shortcuts (space/k, ← →, j l, ↑ ↓, m, f, c, < >). No external library (no HLS).

    <x-kole::video-player :src="$lesson->video_url" :title="$lesson->title" :resume-key="'aula-'.$lesson->id" />

    `src`: address, or [['src' => '…mp4', 'type' => 'video/mp4'], …]. `poster`: image before it starts.
    `tracks`: [['src' => '…vtt', 'label' => 'Português', 'srcLang' => 'pt-BR', 'default' => true], …].
    `speeds`: default [0.5, 1, 1.25, 1.5, 2]. `resumeKey`: remembers (in the browser) where the
    person stopped and continues from there, with "Do início". `resumeAt`: where the person
    stopped, saved by the app (e.g. in the database, per student and lesson) — wins over the
    browser's, so it follows the person to another device; save it with `kl-video-progress`
    (and 0 on `kl-video-ended`). `startAt`: second to start at.
    `ratio`: default "16 / 9". `autoplay`.
    Events on the element: `kl-video-ended` (e.g. mark the lesson as watched) and
    `kl-video-progress` (detail: seconds, duration; seconds 0 after "Do início").

    `provider`: `native` (a file the browser plays, e.g. S3) or `vimeo` (Vimeo's player in an
    iframe, with Vimeo's own controls). Default: `vimeo` when `src` is a vimeo.com address.
    In `vimeo`, `src` is the Vimeo address (`https://vimeo.com/123456789`, with the private
    link's hash or not), the player's (`https://player.vimeo.com/video/…`) or just the number;
    `poster`, `tracks` and `speeds` are Vimeo's (set there); the events, `resumeKey` and
    `startAt` work the same (through the player's messages, without Vimeo's SDK).
    With a Content-Security-Policy: `frame-src https://player.vimeo.com`.

    <x-kole::video-player :provider="$lesson->video_source" :src="$videoUrl" :resume-key="'aula-'.$lesson->id" />
--}}
@props([
    'src',
    'poster' => null,
    'title' => null,
    'tracks' => [],
    'speeds' => [0.5, 1, 1.25, 1.5, 2],
    'resumeKey' => null,
    'resumeAt' => null,
    'startAt' => null,
    'ratio' => '16 / 9',
    'autoplay' => false,
    'provider' => null,
])
@php
    $vimeo = ($provider ?? (\Celke\Kole\Video::isVimeo($src) ? 'vimeo' : 'native')) === 'vimeo';
    $sources = is_string($src) ? [['src' => $src]] : $src;
    $tracks = (array) $tracks;
    $captionsOn = collect($tracks)->contains(fn ($k) => ! empty($k['default']));
    $rate = fn ($s) => \Celke\Kole\Format::number($s, 0, 2).'×';
    $speedLabels = collect($speeds)->mapWithKeys(fn ($s) => [(string) $s => $rate($s)])->all();
    $menuId = 'kl-video-'.substr(md5(json_encode($sources).$resumeKey), 0, 8).'-speed';
    $resumes = $resumeKey || $resumeAt !== null;
    $ratio = preg_match('/^[0-9.]+\s*\/\s*[0-9.]+$/', (string) $ratio) ? $ratio : '16 / 9';
    if ($vimeo) {
        $player = is_string($src) ? \Celke\Kole\Video::vimeoPlayerUrl($src) : null;
        if ($player !== null && $autoplay) {
            $player .= (str_contains($player, '?') ? '&' : '?').'autoplay=1';
        }
        if ($player !== null && $startAt) {
            $player = preg_replace('/#.*$/', '', $player).'#t='.(int) $startAt.'s';
        }
    }
@endphp
@if ($vimeo)
<div {{ $attributes->class(['kl-video', 'kl-video--embed']) }} role="region" aria-label="{{ $title ?? __('kole::messages.videoPlayer.label') }}"
     data-kl-video="vimeo" data-kl-vars="--kl-video-ratio: {{ $ratio }}"
     @if ($resumeKey) data-resume-key="{{ $resumeKey }}" @endif
     @if ($resumeAt !== null) data-resume-at="{{ max(0, (float) $resumeAt) }}" @endif>
    @if ($player !== null)
        {{-- with resumeKey/resumeAt the script sets the address (it knows where the person stopped) --}}
        <iframe class="kl-video-media" @if ($resumes) data-kl-video-src="{{ $player }}" @else src="{{ $player }}" @endif
                title="{{ $title ?? __('kole::messages.videoPlayer.label') }}" allow="autoplay; fullscreen; picture-in-picture; encrypted-media"
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        <div class="kl-video-resume" role="status" hidden data-kl-video-resume>
            <span data-kl-video-resumed></span>
            <button type="button" data-kl-video-restart>{!! \Celke\Kole\Icons::svg('rotate-ccw') !!}{{ __('kole::messages.videoPlayer.restart') }}</button>
        </div>
    @else
        <div class="kl-video-error" role="alert">
            {!! \Celke\Kole\Icons::svg('circle-alert') !!}{{ __('kole::messages.videoPlayer.loadError') }}
        </div>
    @endif
</div>
@else
<div {{ $attributes->class(['kl-video']) }} role="region" aria-label="{{ $title ?? __('kole::messages.videoPlayer.label') }}"
     data-kl-video data-kl-vars="--kl-video-ratio: {{ $ratio }}"
     @if ($resumeKey) data-resume-key="{{ $resumeKey }}" @endif
     @if ($resumeAt !== null) data-resume-at="{{ max(0, (float) $resumeAt) }}" @endif
     @if ($startAt) data-start-at="{{ (float) $startAt }}" @endif
     data-rates="{{ json_encode($speedLabels, JSON_UNESCAPED_UNICODE) }}">
    <video class="kl-video-media" @if ($poster) poster="{{ \Celke\Kole\Url::image($poster) }}" @endif preload="metadata" playsinline @if ($autoplay) autoplay @endif>
        @foreach ($sources as $s)
            <source src="{{ \Celke\Kole\Url::link($s['src'] ?? null) }}" @if (! empty($s['type'])) type="{{ $s['type'] }}" @endif>
        @endforeach
        @foreach ($tracks as $k)
            <track src="{{ \Celke\Kole\Url::link($k['src'] ?? null) }}" label="{{ $k['label'] ?? '' }}" srclang="{{ $k['srcLang'] ?? $k['srclang'] ?? '' }}" kind="{{ $k['kind'] ?? 'subtitles' }}" @if (! empty($k['default'])) default @endif>
        @endforeach
    </video>

    <div class="kl-video-error" role="alert" hidden data-kl-video-error>
        {!! \Celke\Kole\Icons::svg('circle-alert') !!}{{ __('kole::messages.videoPlayer.loadError') }}
    </div>
    <button type="button" class="kl-video-big" aria-label="{{ __('kole::messages.videoPlayer.play') }}" data-kl-video-play>
        {!! \Celke\Kole\Icons::svg('play') !!}
    </button>
    <div class="kl-video-resume" role="status" hidden data-kl-video-resume>
        <span data-kl-video-resumed></span>
        <button type="button" data-kl-video-restart>{!! \Celke\Kole\Icons::svg('rotate-ccw') !!}{{ __('kole::messages.videoPlayer.restart') }}</button>
    </div>

    <div class="kl-video-bar">
        <input type="range" class="kl-video-seek" min="0" max="0" step="0.1" value="0" disabled aria-label="{{ __('kole::messages.videoPlayer.seek') }}" data-kl-video-seek>
        <div class="kl-video-controls">
            <button type="button" class="kl-video-btn" aria-label="{{ __('kole::messages.videoPlayer.play') }}" data-kl-video-play>
                <span data-kl-video-icon="play">{!! \Celke\Kole\Icons::svg('play') !!}</span>
                <span data-kl-video-icon="pause" hidden>{!! \Celke\Kole\Icons::svg('pause') !!}</span>
            </button>
            <div class="kl-video-volume">
                <button type="button" class="kl-video-btn" aria-label="{{ __('kole::messages.videoPlayer.mute') }}" data-kl-video-mute>
                    <span data-kl-video-icon="loud">{!! \Celke\Kole\Icons::svg('volume-2') !!}</span>
                    <span data-kl-video-icon="quiet" hidden>{!! \Celke\Kole\Icons::svg('volume-x') !!}</span>
                </button>
                <input type="range" class="kl-video-volume-range" min="0" max="1" step="0.05" value="1" aria-label="{{ __('kole::messages.videoPlayer.volume') }}" data-kl-video-volume data-kl-vars="--kl-video-progress: 100%">
            </div>
            <span class="kl-video-time" data-kl-video-time>0:00 / 0:00</span>
            <span class="kl-video-spacer"></span>
            <div class="kl-video-speed">
                <button type="button" class="kl-video-btn kl-video-btn--text" aria-label="{{ __('kole::messages.videoPlayer.speed') }}: {{ __('kole::messages.videoPlayer.normal') }}"
                        aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $menuId }}" data-kl-video-speed>{{ $rate(1) }}</button>
                <ul class="kl-video-menu" id="{{ $menuId }}" role="menu" aria-label="{{ __('kole::messages.videoPlayer.speed') }}" hidden>
                    @foreach ($speeds as $s)
                        <li role="none">
                            <button type="button" role="menuitemradio" aria-checked="{{ $s == 1 ? 'true' : 'false' }}" data-kl-video-rate="{{ $s }}">
                                {{ $s == 1 ? __('kole::messages.videoPlayer.normal') : $rate($s) }}<span data-kl-video-check @unless ($s == 1) hidden @endunless>{!! \Celke\Kole\Icons::svg('check') !!}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            @if (count($tracks))
                <button type="button" @class(['kl-video-btn', 'is-on' => $captionsOn]) aria-label="{{ __('kole::messages.videoPlayer.'.($captionsOn ? 'captionsOff' : 'captions')) }}"
                        aria-pressed="{{ $captionsOn ? 'true' : 'false' }}" data-kl-video-captions>
                    {!! \Celke\Kole\Icons::svg('captions') !!}
                </button>
            @endif
            <button type="button" class="kl-video-btn" aria-label="{{ __('kole::messages.videoPlayer.pictureInPicture') }}" data-kl-video-pip>
                {!! \Celke\Kole\Icons::svg('picture-in-picture-2') !!}
            </button>
            <button type="button" class="kl-video-btn" aria-label="{{ __('kole::messages.videoPlayer.fullscreen') }}" data-kl-video-fullscreen>
                <span data-kl-video-icon="enter">{!! \Celke\Kole\Icons::svg('maximize') !!}</span>
                <span data-kl-video-icon="exit" hidden>{!! \Celke\Kole\Icons::svg('minimize') !!}</span>
            </button>
        </div>
    </div>
</div>
@endif
