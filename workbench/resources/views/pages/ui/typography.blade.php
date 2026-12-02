{{-- kole-react demo/pages/ui/Typography.tsx --}}
@php
    $scale = [
        ['--fs-display-2', '34px', 'heroLoginGreeting'], ['--fs-display', '24px', 'dashboardNumbersHighlights'], ['--fs-title', '20px', 'pageTitleOneOnly'],
        ['--fs-title-section', '16px', 'formSectionDialogTitle'], ['--fs-body', '14px', 'appReadingBody'], ['--fs-body-2', '13px', 'denseSecondaryMenuTable'],
        ['--fs-caption', '12px', 'fieldLabelHintError'], ['--fs-micro', '11px', 'structuralUppercaseCounters'],
    ];
    $phrase = t('pages.typography.texts.greatestGloryLivingLies');
    $quotes = ['primary' => t('pages.typography.texts.primary'), 'secondary' => t('pages.typography.texts.secondary'), 'warning' => t('pages.typography.texts.warning'),
        'success' => t('pages.typography.texts.success'), 'info' => tc('informativa'), 'danger' => t('pages.typography.texts.danger')];
@endphp
<x-layouts.demo :title="t('pages.typography.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.typography.title')" icon="file-type" breadcrumb />

        <div class="demo-columns">
            <x-block :title="t('pages.typography.sections.headingsH1H6')">
                <div class="demo-type-titles">
                    @foreach (range(1, 6) as $n)
                        <h{{ $n }}>{{ t('pages.typography.texts.h'.$n.'LibraryHeading') }}</h{{ $n }}>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.displayHeadings')" :description="t('pages.typography.texts.heroesLargeNumbers')">
                <div class="demo-type-display">
                    @foreach ([4.5, 4, 3.5, 3, 2.5, 2] as $i => $size)
                        <p {!! \Celke\Kole\Css::attr(['--wb-fs' => $size.'rem']) !!} class="wb-fs">{{ t('pages.typography.texts.display') }}{{ $i + 1 }}</p>
                    @endforeach
                </div>
            </x-block>

            <x-block :title="t('pages.typography.sections.textElements')">
                <div class="demo-type-text">
                    <p>{{ rich('pages.typography.texts.useMarkTagHighlight') }}</p>
                    <p><del>{{ t('pages.typography.texts.lineTreatedDeletedText') }}</del></p>
                    <p>{{ rich('pages.typography.texts.lineTreatedTextNo') }}</p>
                    <p><ins>{{ t('pages.typography.texts.lineTreatedAdditionDocument') }}</ins></p>
                    <p>{{ rich('pages.typography.texts.lineAppearsUnderlined') }}</p>
                    <p>{{ rich('pages.typography.texts.lineTreatedFinePrint') }}</p>
                    <p>{{ rich('pages.typography.texts.lineAppearsBold') }}</p>
                    <p>{{ rich('pages.typography.texts.lineAppearsItalics') }}</p>
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.projectScale')" :description="t('pages.typography.texts.sizesComeFsTokens')">
                <div class="demo-type-scale">
                    @foreach ($scale as [$token, $px, $use])
                        <div class="demo-type-scale-line">
                            <span class="wb-fs-token" {!! \Celke\Kole\Css::attr(['--wb-fs' => 'var('.$token.')']) !!}>{{ t('pages.typography.texts.sampleText') }}</span>
                            <code>{{ $token }} · {{ $px }}</code>
                            <small>{{ t('pages.typography.texts.'.$use) }}</small>
                        </div>
                    @endforeach
                </div>
            </x-block>
        </div>

        <x-block :title="t('pages.typography.sections.leadParagraph')" :description="t('pages.typography.texts.littleLargerLighterThan')">
            <div class="demo-type-text">
                <p class="demo-type-lead">{{ t('pages.typography.texts.leadParagraphStandsOut') }}</p>
                <p>{{ t('pages.typography.texts.thereManyVariationsPassages') }}</p>
            </div>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.typography.sections.definitionList')">
                <dl class="demo-type-dl">
                    <dt>{{ t('pages.typography.texts.definitionList') }}</dt>
                    <dd>{{ t('pages.typography.texts.perfectDefiningTerms') }}</dd>
                    <dt>{{ t('pages.typography.texts.term') }}</dt>
                    <dd><p>{{ t('pages.typography.texts.definitionTerm') }}</p><p>{{ t('pages.typography.texts.anotherDefinition') }}</p></dd>
                    <dt>{{ t('pages.typography.texts.anotherTerm') }}</dt>
                    <dd>{{ t('pages.typography.texts.definitionShortNoExtra') }}</dd>
                    <dt class="demo-type-truncate">{{ t('pages.typography.texts.longTermGetsTruncated') }}</dt>
                    <dd>{{ t('pages.typography.texts.useTextOverflowEllipsis') }}</dd>
                </dl>
            </x-block>
            <x-block :title="t('pages.typography.sections.unstyledList')">
                <ul class="demo-type-list-plain">
                    <li>{{ t('pages.typography.texts.list') }}</li>
                    <li>{{ t('pages.typography.texts.appearsNoStylingAll') }}</li>
                    <li>{{ t('pages.typography.texts.structureStillList') }}</li>
                    <li>{{ t('pages.typography.texts.butStyleOnlyApplies') }}<ul>
                            <li>{{ t('pages.typography.texts.listsInside') }}</li>
                            <li>{{ t('pages.typography.texts.notAffected') }}</li>
                            <li>{{ t('pages.typography.texts.keepTheirBullet') }}</li>
                        </ul>
                    </li>
                    <li>{{ t('pages.typography.texts.canUsefulSomeCases') }}</li>
                </ul>
            </x-block>
            <x-block :title="t('pages.typography.sections.leftAlignedQuote')">
                <x-kole::quote author="Nelson Mandela">{{ $phrase }}</x-kole::quote>
            </x-block>
            <x-block :title="t('pages.typography.sections.rightAlignedQuote')">
                <x-kole::quote author="Nelson Mandela" align="end" color="accent">{{ $phrase }}</x-kole::quote>
            </x-block>
        </div>

        <h2 class="demo-section-title">{{ t('pages.typography.texts.quotesCard') }}</h2>
        <div class="demo-columns-3">
            @foreach ($quotes as $color => $name)
                <x-block :title="t('pages.typography.sections.quote', ['name' => $name])">
                    <x-kole::quote :color="$color" appearance="card" align="center" author="Eleanor Roosevelt">{{ t('pages.typography.texts.futureBelongsThoseWho') }}</x-kole::quote>
                </x-block>
            @endforeach
        </div>

        <div class="demo-columns">
            <x-block :title="t('pages.typography.sections.abbreviations')">
                <div class="demo-type-text">
                    <p><abbr title="{{ t('pages.typography.texts.attribute') }}">{{ t('pages.typography.texts.attr') }}</abbr></p>
                    <p><abbr title="{{ t('pages.typography.texts.hypertextMarkupLanguage') }}" class="demo-type-abbr">{{ t('pages.typography.texts.html') }}</abbr></p>
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.horizontalRules')">
                <div class="demo-type-text">
                    <p>{{ t('pages.typography.texts.paragraphBeforeRuleShow') }}</p>
                    <hr class="demo-type-hr">
                    <p>{{ t('pages.typography.texts.anotherParagraphAfterAlready') }}</p>
                    <hr class="demo-type-hr demo-type-hr--thick">
                </div>
            </x-block>
        </div>

        <div class="demo-columns-4">
            <x-block :title="t('pages.typography.sections.monospace')"><p class="demo-type-mono">{{ t('pages.typography.texts.textMonospaceFont') }}</p></x-block>
            <x-block :title="t('pages.typography.sections.inheritedColor')">
                <p class="demo-type-muted">{{ t('pages.typography.texts.mutedText') }}<a href="/ui/typography">{{ t('pages.typography.texts.linkInheritsColor') }}</a>.</p>
            </x-block>
            <x-block :title="t('pages.typography.sections.visibleText')"><p class="demo-type-text-p">{{ t('pages.typography.texts.textVisible') }}</p></x-block>
            <x-block :title="t('pages.typography.sections.invisibleText')" :description="t('pages.typography.texts.takesUpSpaceBut')">
                <p class="demo-type-text-p demo-type-invisible">{{ t('pages.typography.texts.textInvisible') }}</p>
            </x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="t('pages.typography.sections.textCase')">
                <div class="demo-type-text">
                    <p class="demo-type-lowercase">{{ t('pages.typography.texts.lowercasedText') }}</p>
                    <p class="demo-type-uppercase">{{ t('pages.typography.texts.uppercasedText') }}</p>
                    <p class="demo-type-capitalized">{{ t('pages.typography.texts.capitalizedText') }}</p>
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.textDecoration')">
                <div class="demo-type-text">
                    <p class="demo-type-underline">{{ t('pages.typography.texts.textHasLineUnderneath') }}</p>
                    <p class="demo-type-strikethrough">{{ t('pages.typography.texts.textHasLineThrough') }}</p>
                    <p><a href="/ui/typography" class="demo-type-no-line">{{ t('pages.typography.texts.linkHasNoUnderline') }}</a></p>
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.weightItalics')">
                <div class="demo-type-text">
                    @foreach ([800 => 'Texto extranegrito.', 700 => 'Texto em negrito.', 600 => 'Texto seminegrito.', 500 => 'Texto médio.', 400 => 'Texto normal.', 300 => 'Texto leve.'] as $w => $txt)
                        <p class="wb-fw-{{ $w }}">{{ tc($txt) }} <code>{{ $w }}</code></p>
                    @endforeach
                    <p>{{ rich('pages.typography.texts.italicText') }}</p>
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.lineHeight')">
                <div class="demo-type-text">
                    @foreach ([1, 1.25, 1.5, 2] as $a)
                        <p class="demo-type-leading wb-lh" {!! \Celke\Kole\Css::attr(['--wb-lh' => (string) $a]) !!}><code>line-height: {{ $a }}</code>{{ t('pages.typography.texts.longParagraphWrittenShow') }}</p>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.alignment')">
                <div class="demo-type-text">
                    <p class="wb-ta-start">{{ t('pages.typography.texts.textAlignedStart') }}</p>
                    <p class="wb-ta-center">{{ t('pages.typography.texts.centeredText') }}</p>
                    <p class="wb-ta-end">{{ t('pages.typography.texts.textAlignedEnd') }}</p>
                    <p class="wb-ta-justify">{{ t('pages.typography.texts.justifiedTextLinesTake') }}</p>
                </div>
            </x-block>
            <x-block :title="t('pages.typography.sections.textWrappingTruncation')">
                <div class="demo-type-text">
                    <div class="demo-type-box" {!! \Celke\Kole\Css::attr(['width' => '9rem']) !!}>{{ t('pages.typography.texts.textWraps') }}</div>
                    <div class="demo-type-box wb-nowrap" {!! \Celke\Kole\Css::attr(['width' => '9rem']) !!}>{{ t('pages.typography.texts.textDoesntWrapOverflows') }}</div>
                    <div class="demo-type-box demo-type-truncate" {!! \Celke\Kole\Css::attr(['width' => '12rem']) !!}>{{ t('pages.typography.texts.textTruncatedEllipsisEnd') }}</div>
                    <div class="demo-type-box wb-anywhere" {!! \Celke\Kole\Css::attr(['width' => '9rem']) !!}>{{ t('pages.typography.texts.endlesswordsthatbreakatanypoint') }}</div>
                </div>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
