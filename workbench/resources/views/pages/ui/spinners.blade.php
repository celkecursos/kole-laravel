{{-- kole-react demo/pages/ui/Spinners.tsx --}}
@php $colors = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'accent', 'dark']; @endphp
<x-layouts.demo :title="t('pages.spinners.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.spinners.title')" icon="loader-circle" breadcrumb />
        <div class="demo-columns">
            <x-block :title="t('pages.spinners.sections.ring')" :description="t('pages.spinners.texts.spinsNonstopTextGoes')">
                <div><x-kole::spinner /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.ringColors')">
                <div class="demo-line demo-line--center">@foreach ($colors as $c)<x-kole::spinner :color="$c" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.pulse')" :description="t('pages.spinners.texts.growsFadesSubtlerWaits')">
                <div><x-kole::spinner type="pulse" /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.pulseColors')">
                <div class="demo-line demo-line--center">@foreach ($colors as $c)<x-kole::spinner type="pulse" :color="$c" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.dots')" :description="t('pages.spinners.texts.threeDotsBlinkingSequence')">
                <div><x-kole::spinner type="dots" /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.dotsColors')">
                <div class="demo-line demo-line--center">@foreach ($colors as $c)<x-kole::spinner type="dots" :color="$c" size="small" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.alignmentFlex')" :description="t('pages.spinners.texts.textOneSideSpinner')">
                <div class="demo-spinner-flex"><x-kole::spinner /></div>
                <div class="demo-spinner-flex demo-spinner-flex--between">{{ rich('pages.spinners.texts.loading') }}<x-kole::spinner :label="t('pages.spinners.texts.loadingList')" /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.floatingAlignment')">
                <div class="demo-spinner-flow"><x-kole::spinner class="demo-spinner-right" /></div>
                <div class="demo-spinner-flow"><x-kole::spinner class="demo-spinner-left" /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.centered')">
                <div class="demo-spinner-center"><x-kole::spinner /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.margin')" :description="t('pages.spinners.texts.spaceAroundSeparatedContent')">
                <div><x-kole::spinner class="demo-spinner-margin" /></div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.sizes')" :description="t('pages.spinners.texts.pequenoMedioGrandeAny')">
                <div class="demo-line demo-line--center">
                    <x-kole::spinner size="small" />
                    <x-kole::spinner type="pulse" size="small" />
                    <x-kole::spinner size="medium" />
                    <x-kole::spinner type="pulse" size="medium" />
                    <x-kole::spinner size="large" />
                    <x-kole::spinner type="pulse" size="large" />
                    <x-kole::spinner size="3.5rem" />
                </div>
            </x-block>
            <x-block :title="t('pages.spinners.sections.visibleLabel')">
                <div class="demo-line demo-line--center">
                    <x-kole::spinner show-label size="small" />
                    <x-kole::spinner type="pulse" color="success" show-label :label="t('pages.spinners.texts.syncing')" size="small" />
                    <x-kole::spinner type="dots" color="accent" show-label :label="t('pages.spinners.texts.typing')" size="small" />
                </div>
            </x-block>
        </div>
        <x-block :title="t('pages.spinners.sections.buttons')" :description="rich('pages.spinners.texts.buttonsDesc')">
            <div class="demo-line demo-line--center">
                <x-kole::button appearance="soft" format="rectangle" class="kl-btn--icon" :aria-label="t('pages.spinners.texts.loading2')" disabled><x-kole::spinner size="0.875rem" color="current" /></x-kole::button>
                <x-kole::button appearance="soft" format="rectangle" disabled><x-kole::spinner size="0.875rem" color="current" label="" />{{ t('pages.spinners.texts.loading3') }}</x-kole::button>
                <x-kole::button appearance="soft" format="rectangle" class="kl-btn--icon" :aria-label="t('pages.spinners.texts.loading2')" disabled><x-kole::spinner type="pulse" size="0.875rem" color="current" /></x-kole::button>
                @foreach (['primary', 'secondary', 'success', 'info', 'warning', 'danger'] as $s)
                    <x-kole::button :severity="$s" appearance="soft" format="rectangle" disabled><x-kole::spinner type="pulse" size="0.875rem" color="current" label="" />{{ t('pages.spinners.texts.loading3') }}</x-kole::button>
                @endforeach
                <x-kole::button severity="dark" format="rectangle" disabled><x-kole::spinner size="0.875rem" color="current" label="" />{{ t('pages.spinners.texts.loading3') }}</x-kole::button>
            </div>
            <div class="demo-line demo-line--center">
                <x-kole::button :label="t('pages.spinners.texts.saving')" icon="save" :loading="true" format="rectangle" />
                <span class="demo-block-desc demo-spinner-note">{{ t('pages.spinners.texts.buttonItselfHasLoading') }}</span>
            </div>
        </x-block>
        <div class="demo-columns">
            <x-block :title="t('pages.spinners.sections.skeletons')" :description="t('pages.spinners.texts.skeletonTakesContentsPlace')">
                <x-kole::card>
                    <div class="demo-stack-p">
                        <x-kole::skeleton width="60%" />
                        <x-kole::skeleton />
                        <x-kole::skeleton width="80%" />
                        <x-kole::skeleton width="2.5rem" height="2.5rem" format="circle" />
                    </div>
                </x-kole::card>
            </x-block>
            <x-block :title="t('pages.spinners.sections.loading')" :description="t('pages.spinners.texts.spinnerMessageWholeAreas')">
                <x-kole::card><x-kole::loading :message="t('pages.spinners.texts.loading2')" /></x-kole::card>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
