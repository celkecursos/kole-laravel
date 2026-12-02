{{--
    Waiting indicator for a section or page. For lists, prefer <x-kole::skeleton>.
    <x-kole::loading message="Carregando pedidos" /> · `logo` (image URL in place of the ring) ·
    `blocking`: covers the whole page and blocks interaction.
--}}
@props(['message' => __('kole::messages.common.loading'), 'logo' => null, 'blocking' => false])
@php $logo = \Celke\Kole\Url::image($logo); @endphp
<div {{ $attributes->class(['kl-loading', 'kl-loading--overlay' => $blocking]) }} role="status" @if ($blocking) aria-busy="true" @endif>
    <div class="kl-loading-panel" tabindex="-1">
        <span class="kl-loading-stack">
            @if ($logo)
                <img class="kl-loading-logo" src="{{ $logo }}" alt="" aria-hidden="true">
            @else
                <span class="kl-loading-ring" aria-hidden="true"></span>
            @endif
            <span class="kl-loading-dash" aria-hidden="true"></span>
            <span class="kl-loading-text">
                <span>{{ $message }}</span>
                <span class="kl-loading-points" aria-hidden="true"><span></span><span></span><span></span></span>
            </span>
        </span>
    </div>
</div>
