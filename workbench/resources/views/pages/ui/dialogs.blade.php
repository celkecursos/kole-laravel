{{-- kole-react demo/pages/ui/Dialogs.tsx — each dialog opens with data-kl-open="id" --}}
@php
    $sizes = [['small', t('pages.dialogs.texts.small'), '28rem (448px)'], ['medium', t('pages.dialogs.texts.medium'), '42rem (672px)'], ['large', t('pages.dialogs.texts.large'), '60rem (960px)'], ['full', t('pages.dialogs.texts.fullScreen'), '96% da tela × 90% de altura']];
@endphp
<x-layouts.demo :title="t('pages.dialogs.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.dialogs.title')" icon="app-window" breadcrumb />
        <x-block :title="t('pages.dialogs.sections.sizesToneClosing')" :description="t('pages.dialogs.texts.chooseHeaderToneWhether')">
            <div class="demo-line">
                @foreach ($sizes as [$size, $label])
                    <x-kole::button :label="$label" icon="app-window" severity="secondary" :data-kl-open="'dialog-'.$size" />
                @endforeach
                <x-kole::button :label="t('pages.dialogs.texts.dark')" icon="app-window" severity="secondary" appearance="outline" data-kl-open="dialog-dark" />
                <x-kole::button :label="t('pages.dialogs.texts.closeEscOutsideClick').' ✕'" icon="app-window" severity="secondary" appearance="outline" data-kl-open="dialog-locked" />
            </div>
        </x-block>
        <div class="demo-columns">
            <x-block :title="t('pages.dialogs.sections.recordDetails')" :description="t('pages.dialogs.texts.readOnlyContentActions')">
                <div><x-kole::button :label="t('pages.dialogs.texts.viewOrder')" icon="shopping-cart" severity="secondary" data-kl-open="dialog-details" /></div>
            </x-block>
            <x-block :title="t('pages.dialogs.sections.formModal')" :description="rich('pages.dialogs.texts.formModalDesc')">
                <div><x-kole::button :label="t('pages.dialogs.texts.newProduct')" icon="plus" severity="secondary" data-kl-open="dialog-product" /></div>
            </x-block>
            <x-block :title="t('pages.dialogs.sections.sidePanel')" :description="rich('pages.dialogs.texts.sidePanelDesc')">
                <div><x-kole::button :label="t('pages.dialogs.texts.notifications')" icon="panel-right" severity="secondary" data-kl-open="dialog-side" /></div>
            </x-block>
        </div>
    </div>

    @foreach ([...$sizes, ['medium', t('pages.dialogs.texts.medium'), '42rem (672px)', 'dark', true, t('pages.dialogs.texts.dark')], ['medium', t('pages.dialogs.texts.medium'), '42rem (672px)', 'light', false]] as $i => $d)
        @php
            [$size, $label, $width] = $d;
            $tone = $d[3] ?? 'light';
            $dismissible = $d[4] ?? true;
            $titleLabel = $d[5] ?? $label;
            $id = $i < 4 ? 'dialog-'.$size : ($tone === 'dark' ? 'dialog-dark' : 'dialog-locked');
        @endphp
        <x-kole::dialog :id="$id" :title="t('pages.dialogs.texts.dialog', ['v' => mb_strtolower($titleLabel)])" icon="app-window" :size="$size" :tone="$tone" :dismissible="$dismissible">
            <div class="demo-stack-p">
                <code>&lt;x-kole::dialog size="{{ $size }}"{{ $tone === 'dark' ? ' tone="dark"' : '' }}{{ $dismissible ? '' : ' :dismissible="false"' }}&gt;</code>
                <div class="demo-grid">
                    <x-kole::details :label="t('pages.dialogs.texts.size')" :value="$label" />
                    <x-kole::details :label="t('pages.dialogs.texts.maxWidth')" :value="$width" />
                    <x-kole::details :label="t('pages.dialogs.texts.tone')" :value="$tone === 'dark' ? 'Escuro' : 'Claro'" />
                    <x-kole::details :label="t('pages.dialogs.texts.escOutsideClick')" :value="$dismissible ? 'Fecha' : 'Não fecha'" />
                </div>
            </div>
            <x-slot:footer>
                <x-kole::button :label="t('pages.dialogs.texts.cancel')" severity="secondary" data-kl-close />
                <x-kole::button :label="t('pages.dialogs.texts.confirm')" icon="check" data-kl-close />
            </x-slot:footer>
        </x-kole::dialog>
    @endforeach

    <x-kole::dialog id="dialog-details" :title="t('pages.dialogs.texts.orderDetails')" icon="shopping-cart">
        <div class="demo-grid">
            <x-kole::details :label="t('pages.dialogs.texts.order')" value="PED-2026-0042" />
            <x-kole::details :label="t('pages.dialogs.texts.customer')" value="Mercado Bom Preço" />
            <x-kole::details :label="t('pages.dialogs.texts.payment')" value="Pix" />
            <x-kole::details :label="t('pages.dialogs.texts.items')" value="16" />
            <x-kole::details :label="t('pages.dialogs.texts.delivery')" value="15/11/2026" />
            <x-kole::details :label="t('pages.dialogs.texts.status')"><x-kole::status :label="t('pages.dialogs.texts.paid')" severity="info" /></x-kole::details>
        </div>
        <x-slot:footer>
            <x-kole::button :label="t('pages.dialogs.texts.close')" severity="secondary" data-kl-close />
            <x-kole::button :label="t('pages.dialogs.texts.edit')" icon="pencil" data-kl-close />
        </x-slot:footer>
    </x-kole::dialog>

    <x-kole::dialog id="dialog-product" :title="t('pages.dialogs.texts.newProduct')" icon="package" :open="$errors->has('product_name')">
        <form id="form-product" method="POST" action="{{ route('examples.echo') }}">
            @csrf
            <input type="hidden" name="_message" value="{{ t('pages.dialogs.texts.productSaved') }}">
            <x-kole::form-section :legend="t('pages.dialogs.sections.productDetails')" icon="package" modal>
                <x-kole::text-field name="product_name" :label="t('pages.dialogs.texts.productName')" required class="kl-col-2" />
                <x-kole::select-field name="category" :label="t('pages.dialogs.texts.category')" :options="['ali' => t('pages.dialogs.texts.food'), 'beb' => t('pages.dialogs.texts.drinks'), 'lim' => t('pages.dialogs.texts.cleaning')]" />
            </x-kole::form-section>
            <x-kole::form-section :legend="t('pages.dialogs.sections.variants')" icon="list" modal>
                <x-slot:actions><x-kole::button :label="t('pages.dialogs.texts.add')" icon="plus" severity="secondary" appearance="text" /></x-slot:actions>
                <x-kole::text-field name="variant" :label="t('pages.dialogs.texts.sizeFlavor')" class="kl-col-full" />
            </x-kole::form-section>
        </form>
        <x-slot:footer>
            <x-kole::button label="Cancelar" severity="secondary" appearance="outline" data-kl-close />
            <x-kole::button type="submit" form="form-product" label="Salvar" icon="save" />
        </x-slot:footer>
    </x-kole::dialog>

    <x-kole::dialog id="dialog-side" appearance="side" size="small" :title="t('pages.dialogs.texts.notifications')" icon="bell">
        <div class="demo-stack-p">
            @foreach (['Pagamento confirmado — PED-2026-0042', 'Novo cliente cadastrado', 'Estoque baixo — Café 500 g', 'Entrega concluída — PED-2026-0038'] as $i => $text)
                <x-kole::card>
                    <div class="demo-card-title wb-mb-0">{{ $text }}</div>
                    <span class="wb-caption">{{ t('pages.dialogs.texts.minAgo', ['n' => $i * 15 + 5]) }}</span>
                </x-kole::card>
            @endforeach
        </div>
        <x-slot:footer><x-kole::button :label="t('pages.dialogs.texts.markAllRead')" severity="secondary" data-kl-close /></x-slot:footer>
    </x-kole::dialog>
</x-layouts.demo>
