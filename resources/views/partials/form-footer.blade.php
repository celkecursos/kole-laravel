{{-- Footer of <x-kole::form>: pending count, extra actions, Cancel and Save. --}}
<div class="kl-form-footer">
    @if ($pendingCount !== null)
        <span @class(['kl-form-pending', 'is-warning' => $pendingCount, 'is-success' => ! $pendingCount]) role="status">
            {!! \Celke\Kole\Icons::svg($pendingCount ? 'circle-alert' : 'circle-check') !!}
            {{ $pendingCount ? "{$pendingCount} campo(s) a corrigir" : __('kole::messages.form.ready') }}
        </span>
    @endif
    <span class="kl-form-footer-spacer"></span>
    {{ $actions ?? '' }}
    @if ($defaultActions)
        @if ($back)
            <x-kole::button :href="$back" :label="$readOnly ? __('kole::messages.common.close') : __('kole::messages.common.cancel')" severity="secondary" />
        @endif
        @unless ($readOnly)
            <x-kole::button type="submit" :form="$formId" :label="$saveLabel" icon="save" />
        @endunless
    @endif
</div>
