{{-- kole-react demo/pages/ui/Progress.tsx --}}
@php
    $values = [10, 25, 50, 75, 100];
    $colors = ['primary', 'accent', 'success', 'info', 'warning'];
    $colors2 = ['secondary', 'warning', 'info', 'success', 'danger'];
    // the "dynamic value" block: the server draws the bar for ?upload=N
    $upload = max(0, min(100, (int) request('upload', 40)));
@endphp
<x-layouts.demo :title="t('pages.progress.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.progress.title')" icon="chart-column" breadcrumb />
        <div class="demo-columns">
            <x-block :title="t('pages.progress.sections.basic')">
                <div class="demo-progress-stack">@foreach ($values as $v)<x-kole::progress :value="$v" :label="t('pages.progress.texts.example', ['v' => $v])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.colors')">
                <div class="demo-progress-stack">@foreach ($colors2 as $i => $c)<x-kole::progress :value="$values[$i]" :color="$c" :label="t('pages.progress.texts.example2', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.striped')">
                <div class="demo-progress-stack">@foreach ($colors as $i => $c)<x-kole::progress :value="$values[$i]" :color="$c" appearance="striped" height="lg" :label="t('pages.progress.texts.striped', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.heights')" :description="t('pages.progress.texts.xsSmMdDefault')">
                <div class="demo-progress-stack">@foreach (['xs', 'sm', 'md', 'lg', 'xl'] as $i => $a)<x-kole::progress :value="$values[$i]" :height="$a" :label="t('pages.progress.texts.height', ['a' => $a])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.animatedStripes')">
                <div class="demo-progress-stack">@foreach ($colors as $i => $c)<x-kole::progress :value="$values[$i]" :color="$c" appearance="striped" animated height="lg" :label="t('pages.progress.texts.animated', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.gradient')">
                <div class="demo-progress-stack">@foreach ($colors as $i => $c)<x-kole::progress :value="$values[$i]" :color="$c" appearance="gradient" height="lg" :label="t('pages.progress.texts.gradient', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.valueInsideBar')">
                <div class="demo-progress-stack">@foreach ($colors as $i => $c)<x-kole::progress :value="$values[$i] === 100 ? 90 : $values[$i] + 10" :color="$c" height="xl" show-value="inside" :label="t('pages.progress.texts.label', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.severalBars')" :description="t('pages.progress.texts.segmentsStackedSameTrack')">
                <div class="demo-progress-stack">
                    @foreach (['xs', 'sm', 'lg', 'xl'] as $i => $a)
                        <x-kole::progress :height="$a" :label="t('pages.progress.texts.distribution')" :show-value="$a === 'xl' ? 'inside' : 'none'" :segments="[
                            ['value' => 10 + $i * 5, 'color' => 'primary', 'label' => t('pages.progress.texts.orders')],
                            ['value' => 15 + $i * 3, 'color' => 'success', 'label' => t('pages.progress.texts.paid')],
                            ['value' => 10 + $i * 4, 'color' => $i % 2 ? 'warning' : 'danger', 'label' => t('pages.progress.texts.pending')],
                        ]" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.progress.sections.animatedEntrance')" description="A barra cresce do zero ao aparecer.">
                <div class="demo-progress-stack">@foreach ($colors as $i => $c)<x-kole::progress :value="$values[$i]" :color="$c" appearance="gradient" animate-in :label="t('pages.progress.texts.entrance', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.labelMarkerBubble')">
                <div class="demo-progress-stack demo-progress-stack--gap">
                    @foreach ([['Celulares', 50, 'primary'], ['Relógios', 60, 'accent'], ['Camisetas', 70, 'success']] as [$tag, $v, $c])
                        <x-kole::progress :tag="$tag" :value="$v" :color="$c" height="sm" marker show-value="popover" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.progress.sections.milestones')" :description="t('pages.progress.texts.pointsAlongTrackOnes')">
                <div class="demo-progress-stack demo-progress-stack--gap-p">@foreach ($colors as $i => $c)<x-kole::progress :value="[50, 60, 70, 80, 90][$i]" :color="$c" height="xs" :milestones="[25, 50, 75]" :label="t('pages.progress.texts.steps', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.pillTip')">
                <div class="demo-progress-stack demo-progress-stack--gap">@foreach (['primary', 'accent', 'success'] as $i => $c)<x-kole::progress :value="[50, 60, 70][$i]" :color="$c" height="xs" show-value="pill" :label="t('pages.progress.texts.pill', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.coloredTrackValueEnd')">
                <div class="demo-progress-stack">@foreach ([...$colors, 'danger'] as $i => $c)<x-kole::progress :value="[10, 20, 40, 60, 80, 100][$i]" :color="$c" appearance="gradient" height="lg" colored-track show-value="end" :label="t('pages.progress.texts.track', ['c' => $c])" />@endforeach</div>
            </x-block>
            <x-block :title="t('pages.progress.sections.projectDependencies')">
                <div class="demo-progress-stack">
                    <x-kole::progress height="xl" show-value="inside" :label="t('pages.progress.texts.projectDependencies')" :segments="[
                        ['value' => 25, 'color' => 'primary', 'label' => t('pages.progress.texts.html')],
                        ['value' => 35, 'color' => 'accent', 'label' => t('pages.progress.texts.css')],
                        ['value' => 40, 'color' => 'danger', 'label' => t('pages.progress.texts.javascript')],
                    ]" />
                    <div class="demo-progress-legend">
                        @foreach ([['HTML', 25, 'primary'], ['CSS', 35, 'accent'], ['JavaScript', 40, 'danger']] as [$name, $v, $c])
                            <div class="demo-progress-legend-item"><span>{{ $name }}</span><x-kole::progress :value="$v" :color="$c" height="xs" show-value="end" :label="$name" /></div>
                        @endforeach
                    </div>
                </div>
            </x-block>
        </div>
        <x-block :title="t('pages.progress.sections.dynamicValue')" :description="t('pages.progress.texts.barAnimatesWhenValue')">
            <div class="demo-progress-stack">
                <x-kole::progress :value="$upload" :color="$upload >= 100 ? 'success' : 'primary'" height="lg" appearance="striped" :animated="$upload < 100" show-value="end" :label="t('pages.progress.texts.fileUpload')" />
                <div>
                    {{-- in Blade the value comes from the server: links with ?upload=N --}}
                    <x-kole::button-group :label="t('pages.progress.texts.uploadControl')">
                        <x-kole::button icon="minus" tooltip="−10%" appearance="outline" format="rectangle" size="small" :href="'?upload='.max(0, $upload - 10)" />
                        <x-kole::button :label="t('pages.progress.texts.reset')" appearance="outline" format="rectangle" size="small" href="?upload=0" />
                        <x-kole::button icon="plus" tooltip="+10%" appearance="outline" format="rectangle" size="small" :href="'?upload='.min(100, $upload + 10)" />
                    </x-kole::button-group>
                </div>
            </div>
        </x-block>
    </div>
</x-layouts.demo>
