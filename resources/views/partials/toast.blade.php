<div class="kl-toast kl-toast--{{ $sev }} kl-toast--soft" @if ($sev === 'danger') role="alert" @endif @if ($duration !== null) data-kl-duration="{{ $duration }}" @endif>
    {!! \Celke\Kole\Icons::svg($icon, 'kl-toast-icon') !!}
    <div class="kl-toast-body">
        <strong class="kl-toast-title">{{ $title }}</strong>
        @if ($detail !== null)
            <span class="kl-toast-detail">{{ $detail }}</span>
        @endif
    </div>
    <button type="button" class="kl-toast-close" aria-label="{{ __('kole::messages.toast.close') }}" data-kl-toast-close>{!! \Celke\Kole\Icons::svg('x') !!}</button>
</div>
