{{-- kole-react demo/pages/ui/Notifications.tsx — toasts come from the session (the form posts and comes back) --}}
@php
    $toasts = [
        ['success', 'outline', t('pages.notifications.texts.success'), t('pages.notifications.texts.recordSaved')],
        ['info', 'outline', t('pages.notifications.texts.information'), t('pages.notifications.texts.syncing')],
        ['warning', 'outline', t('pages.notifications.texts.warning'), t('pages.notifications.texts.sessionExpires5Minutes')],
        ['danger', 'outline', t('pages.notifications.texts.error'), t('pages.notifications.texts.failedSave')],
    ];
@endphp
<x-layouts.demo :title="t('pages.notifications.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.notifications.title')" icon="bell" breadcrumb />
        <x-block :title="t('pages.notifications.sections.toasts')" :description="t('pages.notifications.texts.theyAppearCornerGo')">
            <div class="demo-line">
                @foreach ($toasts as [$severity, $appearance, $label, $title])
                    <form method="POST" action="{{ route('examples.echo') }}">
                        @csrf
                        <input type="hidden" name="_severity" value="{{ $severity }}">
                        <input type="hidden" name="_message" value="{{ $title }}">
                        <x-kole::button type="submit" :label="$label" :severity="$severity === 'info' ? 'primary' : $severity" :appearance="$appearance" />
                    </form>
                @endforeach
            </div>
        </x-block>
        <x-block :title="t('pages.notifications.sections.confirmations')" description="data-kl-confirm no formulário ou no botão pede confirmação antes de seguir.">
            <div class="demo-line">
                <form method="POST" action="{{ route('examples.echo') }}" data-kl-confirm="{{ t('pages.notifications.texts.customerGetsSummaryEmail') }}" data-kl-confirm-title="{{ t('pages.notifications.texts.sendOrderCustomer') }}" data-kl-confirm-label="Enviar">
                    @csrf
                    <input type="hidden" name="_message" value="{{ t('pages.notifications.texts.confirmed') }}">
                    <x-kole::button type="submit" :label="t('pages.notifications.texts.confirmar')" severity="secondary" />
                </form>
                <form method="POST" action="{{ route('examples.echo') }}" data-kl-confirm="{{ t('pages.notifications.texts.fiatStradaQbx7h42') }}" data-kl-confirm-title="Remover registro?" data-kl-confirm-label="Remover" data-kl-confirm-severity="danger">
                    @csrf
                    <input type="hidden" name="_message" value="{{ t('pages.notifications.texts.removed') }}">
                    <x-kole::button type="submit" :label="t('pages.notifications.texts.confirmRemove')" icon="trash-2" severity="danger" appearance="outline" />
                </form>
            </div>
        </x-block>
        <div class="demo-columns">
            <x-block :title="t('pages.notifications.sections.blockingLoader')" :description="t('pages.notifications.texts.coversWholeScreenWhile')">
                <x-kole::card><x-kole::loading :message="t('pages.notifications.texts.processing')" /></x-kole::card>
            </x-block>
            <x-block :title="t('pages.notifications.sections.emptyState')" :description="t('pages.notifications.texts.whenListHasNothing')">
                <x-kole::empty-state :title="t('pages.notifications.texts.noItemsOrder')" :description="t('pages.notifications.texts.addProductsCustomerBought')">
                    <x-kole::button :label="t('pages.notifications.texts.addItem')" icon="plus" />
                </x-kole::empty-state>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
