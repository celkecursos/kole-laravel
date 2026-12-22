{{-- kole-react demo/pages/solutions/exams/Manager.tsx (Questions): the booklet's minimum score. Each block saves on its own
     (the forms live after the page form; the fields point to them with form="…"); the session keeps mode, groups and subjects. --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $mode = E::state('mode');
    $modules = E::state('modules');
    $groups = E::state('groups');
    $total = E::questionsTotal($modules);
    $menuIcons = ['editBooklet' => 'pencil', 'minimumScore' => 'layers', 'answerKeyProvisional' => 'file-text', 'answerKeyFinal' => 'circle-check'];
    $groupName = fn ($id) => ($g = collect($groups)->firstWhere('id', $id)) ? E::label($g['name'], 'group') : $x('noGroup');
    $moduleErrors = $errors->getBag('module');
@endphp
<x-layouts.demo :title="$x('questionsTitle', ['exam' => $x('examMorning')])">
    <x-kole::form :title="$x('questionsTitle', ['exam' => $x('examMorning')])" icon="layers" breadcrumb :default-actions="false" data-exams-soon
                  :menu="array_map(fn ($id, $icon) => ['id' => $id, 'label' => $x($id), 'icon' => $icon], array_keys($menuIcons), $menuIcons)"
                  :menu-title="$x('booklet')" active-menu="minimumScore">
        <x-slot:actions>
            <x-kole::button :label="$x('back')" icon="arrow-left" appearance="outline" severity="secondary" :href="E::url('/manager/stages')" />
        </x-slot:actions>

        <x-kole::form-section :legend="$x('minimumScoreType')" icon="target">
            <x-kole::choice-group class="kl-col-full" id="exams-mode" :label="$x('minimumScoreType')" appearance="radio" :value="$mode" data-exams-submit="exams-mode-form"
                                  :options="['whole' => $x('modeWhole'), 'subject' => $x('modeSubject'), 'block' => $x('modeBlock')]" />
            <x-kole::alert class="kl-col-full" severity="info" :message="$x('modeText_'.$mode)" />
            @if ($mode === 'whole')
                <x-kole::text-field type="number" min="1" name="questions" :label="$x('questionsCount')" required :placeholder="$x('questionsCountPh')" value="50" form="exams-whole-form" />
                <x-kole::text-field type="number" min="0" step="0.01" name="points" :label="$x('pointsPerQuestion')" required :placeholder="$x('pointsPh')" value="1" form="exams-whole-form" />
                <x-kole::text-field type="number" min="0" step="0.01" name="cut" :label="$x('cutScore')" :placeholder="$x('cutPh')" form="exams-whole-form" />
                <x-kole::text-field type="number" min="0" step="0.01" name="penalty" :label="$x('penalty')" :tooltip="$x('penaltyHelp')" :placeholder="$x('penaltyPh')" form="exams-whole-form" />
                <div class="kl-col-full exams-right">
                    <x-kole::button type="submit" form="exams-whole-form" :label="$x('save')" icon="check" />
                </div>
            @endif
        </x-kole::form-section>

        @if ($mode === 'block')
            <x-kole::form-section :legend="$x('groupsTitle')" icon="layers">
                <p class="kl-col-full exams-note">{{ $x('groupsText') }}</p>
                <div class="kl-col-full">
                    <x-kole::table :label="$x('groupsTitle')" :empty="! $groups" :empty-title="$x('noGroups')" empty-icon="layers">
                        <x-slot:header>
                            <th scope="col">{{ $x('group') }}</th>
                            <th scope="col" class="is-right" {!! Css::attr(['width' => '12rem']) !!}>{{ $x('groupCut') }}</th>
                            <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
                        </x-slot:header>
                        @foreach ($groups as $g)
                            <tr>
                                <td class="is-featured">{{ E::label($g['name'], 'group') }}</td>
                                <td class="is-right">{{ $g['cut'] === null ? $x('noCut') : (string) $g['cut'] }}</td>
                                <td class="kl-table-col-actions">
                                    <div class="kl-table-actions">
                                        <button type="submit" class="kl-row-action kl-row-action--danger" form="exams-group-remove" name="group" value="{{ $g['id'] }}"
                                                aria-label="{{ $x('delete') }}" title="{{ $x('delete') }}">{!! \Celke\Kole\Icons::svg('trash-2') !!}</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-kole::table>
                </div>
                <div class="kl-col-full exams-inline-add">
                    <x-kole::text-field name="group_name" :label="$x('newGroup')" :placeholder="$x('newGroupPh')" form="exams-group-form" />
                    <x-kole::text-field type="number" min="0" step="0.01" name="group_cut" :label="$x('groupCut')" :placeholder="$x('optional')" form="exams-group-form" />
                    <x-kole::button type="submit" form="exams-group-form" :label="$x('addGroup')" icon="circle-plus" severity="success" />
                </div>
            </x-kole::form-section>
        @endif

        @if ($mode !== 'whole')
            <x-kole::form-section :legend="$x('subjects')" icon="list-checks">
                <p class="kl-col-full exams-note">{{ $x('subjectsText') }}</p>
                <div class="kl-col-full">
                    <x-kole::table :label="$x('subjects')" :empty="! $modules" :empty-title="$x('noModules')" empty-icon="list-checks">
                        <x-slot:header>
                            <th scope="col">{{ $x('name') }}</th>
                            <th scope="col" {!! Css::attr(['width' => '5rem']) !!}>{{ $x('acronym') }}</th>
                            <th scope="col" class="is-right" {!! Css::attr(['width' => '7rem']) !!}>{{ $x('questionsShort') }}</th>
                            <th scope="col" class="is-right" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('pointsShort') }}</th>
                            <th scope="col" class="is-right">{{ $x('penaltyShort') }}</th>
                            @if ($mode === 'subject')
                                <th scope="col" class="is-right">{{ $x('cutScore') }}</th>
                            @else
                                <th scope="col">{{ $x('groupWithCut') }}</th>
                            @endif
                            <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
                        </x-slot:header>
                        @foreach ($modules as $m)
                            @php $name = E::label($m['name'], 'mod'); @endphp
                            <tr>
                                <td class="is-featured">{{ $name }}</td>
                                <td>{{ $m['acronym'] }}</td>
                                <td class="is-right">{{ $m['questions'] }}</td>
                                <td class="is-right">{{ E::number($m['points'], 2) }}</td>
                                <td class="is-right">@if ($m['penalty'] === null)<span class="exams-nowrap">{{ $x('noPenalty') }}</span>@else{{ E::number($m['penalty'], 2) }}@endif</td>
                                @if ($mode === 'subject')
                                    <td class="is-right">@if ($m['cut'] === null)<span class="exams-nowrap">{{ $x('noCut') }}</span>@else{{ E::number($m['cut'], 2) }}@endif</td>
                                @else
                                    <td><x-kole::badge :color="$m['group'] ? 'primary' : 'neutral'" appearance="soft" format="pill" size="small" :label="$groupName($m['group'])" /></td>
                                @endif
                                <td class="kl-table-col-actions">
                                    <div class="kl-table-actions">
                                        <x-kole::row-action icon="pencil" :label="$x('edit')" severity="primary"
                                                            :data-kl-toast="json_encode(['severity' => 'info', 'title' => $x('edit'), 'detail' => $name], JSON_UNESCAPED_UNICODE)" />
                                        <x-kole::row-action icon="trash-2" :label="$x('delete')" severity="danger" method="post" :href="url(E::url('/manager/modules/remove')).'?module='.$m['id']"
                                                            :confirm="$x('deleteModuleText')" :confirm-title="$x('deleteTitle', ['name' => $name])" :confirm-label="$x('delete')" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-kole::table>
                </div>
                <p class="kl-col-full exams-note">{{ $x('totalQuestions', ['n' => $total]) }}</p>
            </x-kole::form-section>

            <x-kole::form-section :legend="$x('newSubject')" icon="circle-plus">
                <x-kole::text-field class="kl-col-2" name="name" :label="$x('name')" required :placeholder="$x('subjectNamePh')" form="exams-module-form" bag="module" />
                <x-kole::text-field name="acronym" :label="$x('acronym')" maxlength="3" :placeholder="$x('acronymPh')" form="exams-module-form" bag="module" />
                <x-kole::text-field type="number" min="1" name="questions" :label="$x('questionsCount')" required :placeholder="$x('subjectQuestionsPh')" form="exams-module-form" bag="module" />
                <x-kole::text-field type="number" min="0" step="0.01" name="points" :label="$x('pointsPerQuestion')" required :placeholder="$x('pointsPh')" form="exams-module-form" bag="module" />
                <x-kole::text-field type="number" min="0" step="0.01" name="penalty" :label="$x('penalty')" :placeholder="$x('penaltyPh')" form="exams-module-form" bag="module" />
                @if ($mode === 'subject')
                    <x-kole::text-field type="number" min="0" step="0.01" name="cut" :label="$x('cutScore')" :placeholder="$x('cutPh')" form="exams-module-form" bag="module" />
                @else
                    <x-kole::select-field name="group" :label="$x('groupWithCut')" :tooltip="$x('groupHelp')" :placeholder="$x('noGroup')" clear-button form="exams-module-form" bag="module"
                                          :options="array_column(array_map(fn ($g) => ['id' => $g['id'], 'label' => $groupName($g['id'])], $groups), 'label', 'id')" />
                @endif
                <div class="kl-col-full exams-right">
                    <x-kole::button type="submit" form="exams-module-form" :label="$x('add')" icon="circle-plus" severity="success" />
                </div>
            </x-kole::form-section>
        @endif
    </x-kole::form>

    {{-- the forms of each block (the page form above only frames them) --}}
    <form id="exams-mode-form" method="POST" action="{{ url(E::url('/manager/mode')) }}" hidden>@csrf<input type="hidden" name="mode" value="{{ $mode }}"></form>
    <form id="exams-whole-form" method="POST" action="{{ url(E::url('/manager/whole')) }}" hidden>@csrf</form>
    <form id="exams-group-form" method="POST" action="{{ url(E::url('/manager/groups')) }}" hidden>@csrf</form>
    <form id="exams-group-remove" method="POST" action="{{ url(E::url('/manager/groups/remove')) }}" hidden>@csrf</form>
    <form id="exams-module-form" method="POST" action="{{ url(E::url('/manager/modules')) }}" novalidate hidden>@csrf</form>
</x-layouts.demo>
