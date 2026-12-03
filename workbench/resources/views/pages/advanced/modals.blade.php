{{-- kole-react demo/pages/advanced/Modals.tsx --}}
@php
    $m = fn (string $k, array $v = []) => t('pages.modals.texts.'.$k, $v);
    $s = fn (string $k) => t('pages.modals.sections.'.$k);
    $paragraph = $m('sampleTextDialogOnly');
    $animations = ['scale' => 'scale', 'slide-right' => 'slideRight', 'slide-up' => 'slideBottom', 'newspaper' => 'newspaper', 'fall' => 'fall',
        'rotate-horizontal' => 'horizontalFlip', 'rotate-vertical' => 'verticalFlip', 'super-scale' => 'superScale', 'licensePlate' => 'sign',
        'flip-up' => 'rotateBottom', 'rotate-left' => 'rotateLeft'];
    $fullScreen = ['always' => 'fullScreen', 'sm' => 'fullScreenBelowSm', 'md' => 'fullScreenBelowMd', 'lg' => 'fullScreenBelowLg', 'xl' => 'fullScreenBelowXl', 'xxl' => 'fullScreenBelowXxl'];
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
    $text = fn (int $n) => new \Illuminate\Support\HtmlString(str_repeat('<p>'.e($paragraph).'</p>', $n));
    // the default footer: Close + Save changes (toast)
    $footer = fn () => new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
        '<x-kole::button :label="$c" severity="secondary" format="rectangle" data-kl-close /><x-kole::button :label="$s" format="rectangle" data-kl-close :data-kl-toast="$toast" />',
        ['c' => $m('close'), 's' => $m('saveChanges'), 'toast' => $json(['severity' => 'success', 'title' => $m('changesSaved')])],
    ));
@endphp
<x-layouts.demo :title="t('pages.modals.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.modals.title')" icon="app-window" breadcrumb />

        <div class="demo-columns-3">
            <x-block :title="$s('basic')"><div><x-kole::button :label="$m('openDialog')" format="rectangle" data-kl-open="md-basic" /></div></x-block>
            <x-block :title="$s('staticBackdrop')" :description="$m('doesntCloseOutsideClick')"><div><x-kole::button :label="$m('openStaticBackdrop')" format="rectangle" data-kl-open="md-static" /></div></x-block>
            <x-block :title="$s('longContent')" :description="$m('dialogGrowsPageScrolls')"><div><x-kole::button :label="$m('openLongContent')" format="rectangle" data-kl-open="md-long" /></div></x-block>

            <x-block :title="$s('top')" :description="$m('defaultDialogCentered')">
                <div class="demo-line">
                    <x-kole::button :label="$m('centered')" format="rectangle" data-kl-open="md-center" />
                    <x-kole::button :label="$m('top')" appearance="outline" format="rectangle" data-kl-open="md-top" />
                </div>
            </x-block>
            <x-block :title="$s('scrollingBody')" :description="$m('fixedHeaderFooterOnly')"><div><x-kole::button :label="$m('openScrollingBody')" format="rectangle" data-kl-open="md-body" /></div></x-block>
            <x-block :title="$s('tooltipsPopovers')" :description="$m('theyWorkInsideDialog')"><div><x-kole::button :label="$m('openDialog')" format="rectangle" data-kl-open="md-tips" /></div></x-block>

            <x-block :title="$s('usingGrid')"><div><x-kole::button :label="$m('openDialog')" format="rectangle" data-kl-open="md-grid" /></div></x-block>
            <x-block :title="$s('switchBetweenDialogs')" :description="$m('oneDialogOpensOther')"><div><x-kole::button :label="$m('openFirst')" format="rectangle" data-kl-open="md-first" /></div></x-block>
            <x-block :title="$s('sizes')">
                <div class="demo-line">
                    <x-kole::button :label="$m('extraLarge')" format="rectangle" data-kl-open="md-xl" />
                    <x-kole::button :label="$m('large')" format="rectangle" data-kl-open="md-lg" />
                    <x-kole::button :label="$m('small')" format="rectangle" data-kl-open="md-sm" />
                </div>
            </x-block>
        </div>

        <x-block :title="$s('fullScreen')" :description="$m('alwaysOnlyBelowScreen')">
            <div class="demo-line">
                @foreach ($fullScreen as $key => $label)
                    <x-kole::button :label="$m($label)" format="rectangle" :data-kl-open="'md-full-'.$key" />
                @endforeach
            </div>
        </x-block>

        <x-block :title="$s('variableContent')" :description="$m('sameDialogFilledAccording')">
            <div class="demo-line">
                @foreach (['@ana', '@bruno', '@celke'] as $i => $d)
                    <x-kole::button :label="$m('message', ['d' => $d])" :severity="['primary', 'accent', 'secondary'][$i]" appearance="outline" format="rectangle" data-kl-open="md-message" :data-wb-recipient="$d" />
                @endforeach
            </div>
        </x-block>

        <x-block :title="$s('entranceEffects')" :description="rich('pages.modals.texts.entranceEffectsDesc')">
            <div class="demo-modals-effects">
                @foreach ($animations as $key => $label)
                    <x-kole::button :label="$m($label)" appearance="outline" format="rectangle" block :data-kl-open="'md-anim-'.$key" />
                @endforeach
            </div>
        </x-block>

        <div class="demo-columns-3">
            <x-block :title="$s('closeButton')"><div><x-kole::close-button /></div></x-block>
            <x-block :title="$s('disabled')"><div><x-kole::close-button disabled /></div></x-block>
            <x-block :title="$s('lightVariant')" :description="$m('darkBackgrounds')">
                <div class="demo-modals-dark">
                    <x-kole::close-button variant="light" />
                    <x-kole::close-button variant="light" disabled />
                </div>
            </x-block>
        </div>
    </div>

    {{-- ---- the dialogs ---- --}}
    <x-kole::dialog id="md-basic" :title="$m('dialogTitle')"><p class="demo-modals-text">{{ $paragraph }}</p><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    <x-kole::dialog id="md-static" :title="$m('staticBackdrop')" :dismissible="false"><p class="demo-modals-text">{{ $m('clickOutsidePressEsc') }}</p><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    <x-kole::dialog id="md-long" :title="$m('longContent')" scroll="page"><div class="demo-modals-text">{{ $text(14) }}</div><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    <x-kole::dialog id="md-center" :title="$m('centered')"><p class="demo-modals-text">{{ $m('dialogSitsMiddleScreen') }}</p><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    <x-kole::dialog id="md-top" :title="$m('top')" position="top"><p class="demo-modals-text">{{ $m('dialogSitsNearTop') }}</p><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    <x-kole::dialog id="md-body" :title="$m('scrollingBody')"><div class="demo-modals-text">{{ $text(14) }}</div><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    <x-kole::dialog id="md-tips" :title="$m('tooltipsPopovers')">
        <div class="demo-modals-text">
            <p>{{ $m('this') }}<x-kole::popover :title="$m('popoverTitle')" :content="$m('popoverContentGoesHere')" position="right"><x-kole::button :label="$m('button')" size="small" appearance="soft" format="rectangle" /></x-kole::popover>{{ $m('opensPopoverClick') }}</p>
            <p>
                <a href="#" data-wb-no-nav data-kl-tooltip="{{ $m('tooltip') }}">{{ $m('link') }}</a>
                e
                <a href="#" data-wb-no-nav data-kl-tooltip="{{ $m('anotherTooltip') }}">{{ $m('otherOne') }}</a>{{ $m('showTooltipsHover') }}</p>
        </div>
        <x-slot:footer>{{ $footer() }}</x-slot:footer>
    </x-kole::dialog>
    <x-kole::dialog id="md-grid" :title="$m('usingGrid')" size="large">
        <div class="demo-modals-grid">
            @foreach ([6, 6, 4, 4, 4, 3, 9] as $n)
                <div class="demo-modals-cell demo-modals-cell--{{ $n }}">{{ $m('col'.$n) }}</div>
            @endforeach
        </div>
        <x-slot:footer>{{ $footer() }}</x-slot:footer>
    </x-kole::dialog>
    <x-kole::dialog id="md-first" :title="$m('firstDialog')">
        <p class="demo-modals-text">{{ $m('showSecondDialogHide') }}</p>
        <x-slot:footer><x-kole::button :label="$m('openSecond')" format="rectangle" data-wb-swap-dialog="md-second" /></x-slot:footer>
    </x-kole::dialog>
    <x-kole::dialog id="md-second" :title="$m('secondDialog')">
        <p class="demo-modals-text">{{ $m('hideDialogShowFirst') }}</p>
        <x-slot:footer><x-kole::button :label="$m('backFirst')" format="rectangle" data-wb-swap-dialog="md-first" /></x-slot:footer>
    </x-kole::dialog>
    @foreach (['xl' => ['xlarge', 'extraLargeDialog'], 'lg' => ['large', 'largeDialog'], 'sm' => ['small', 'smallDialog']] as $id => [$size, $title])
        <x-kole::dialog :id="'md-'.$id" :title="$m($title)" :size="$size"><p class="demo-modals-text">{{ $paragraph }}</p></x-kole::dialog>
    @endforeach
    @foreach ($fullScreen as $key => $label)
        <x-kole::dialog :id="'md-full-'.$key" :title="$m($label)" :size="$key === 'always' ? 'full' : 'large'" :full-screen-below="$key === 'always' ? null : $key">
            {{-- at the full size the body comes without padding (it's made for edge-to-edge content) --}}
            <div @class(['demo-modals-text', 'demo-modals-text--pad' => $key === 'always'])>{{ $text(3) }}</div>
            <x-slot:footer>{{ $footer() }}</x-slot:footer>
        </x-kole::dialog>
    @endforeach
    <x-kole::dialog id="md-message" :title="$m('newMessage', ['recipient' => '{recipient}'])" data-wb-message>
        <div class="demo-stack-p">
            <x-kole::text-field name="recipient" id="md-recipient" :label="$m('recipient')" />
            <x-kole::textarea-field name="message" :label="$m('message2')" />
        </div>
        <x-slot:footer>
            <x-kole::button :label="$m('close')" severity="secondary" format="rectangle" data-kl-close />
            <x-kole::button :label="$m('sendMessage')" icon="send" format="rectangle" data-kl-close data-wb-send
                            :data-wb-toast="$json(['severity' => 'success', 'title' => $m('messageSent'), 'detail' => $m('to', ['recipient' => '{recipient}'])])" />
        </x-slot:footer>
    </x-kole::dialog>
    @foreach ($animations as $key => $label)
        <x-kole::dialog :id="'md-anim-'.$key" :title="$m($label)" :animation="$key"><p class="demo-modals-text">{{ $paragraph }}</p><x-slot:footer>{{ $footer() }}</x-slot:footer></x-kole::dialog>
    @endforeach
</x-layouts.demo>
