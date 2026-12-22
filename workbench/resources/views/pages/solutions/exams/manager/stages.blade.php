{{-- kole-react demo/pages/solutions/exams/Manager.tsx (Stages): stages → exams → booklets; deleting asks first, the session keeps it --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $stages = E::state('stages');
    $soon = fn (string $label) => json_encode(['severity' => 'info', 'title' => $label], JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="$x('stages')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('stages')" icon="list-checks" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('back')" icon="arrow-left" appearance="outline" severity="secondary" :href="E::url('/ranking')" />
                <x-kole::button :label="$x('newStage')" icon="circle-plus" severity="success" :data-kl-toast="$soon($x('newStage'))" />
            </x-slot:actions>
            {{ $x('roleAnalyst') }} · {{ E::TENDER }}
        </x-kole::page-header>

        @if (! $stages)
            <x-kole::card><x-kole::empty-state :title="$x('noStages')" icon="list-checks" /></x-kole::card>
        @endif
        @foreach ($stages as $s)
            <x-kole::card class="exams-stage">
                <x-slot:title>
                    <span class="exams-stage-title">
                        <span class="exams-order">{{ $s['order'] }}</span>
                        {{ $x($s['name']) }}
                        <x-kole::status :label="$s['active'] ? $x('active') : $x('inactive')" :severity="$s['active'] ? 'success' : 'neutral'" />
                    </span>
                </x-slot:title>
                <x-slot:tools>
                    <x-kole::button :label="$x('newExam')" icon="circle-plus" size="small" severity="success" appearance="soft" :data-kl-toast="$soon($x('newExam'))" />
                    <x-kole::button :label="$x('edit')" icon="pencil" size="small" severity="warning" appearance="soft" :data-kl-toast="$soon($x('edit'))" />
                    @include('pages.solutions.exams.manager._remove', ['path' => $s['id'], 'name' => $x($s['name']), 'label' => true])
                </x-slot:tools>
                @if (! $s['exams'])
                    <p class="exams-empty">{{ $x('noExams') }}</p>
                @endif
                @foreach ($s['exams'] as $ei => $e)
                    <section class="exams-exam" aria-label="{{ $x($e['name']) }}">
                        <header class="exams-exam-head">
                            <span class="exams-order exams-order--soft">{{ $ei + 1 }}</span>
                            <h3>{{ $x($e['name']) }}</h3>
                            <x-kole::status :label="$e['active'] ? $x('active') : $x('inactive')" :severity="$e['active'] ? 'success' : 'neutral'" />
                            <span class="exams-exam-tools">
                                <x-kole::button :label="$x('questions')" icon="layers" size="small" severity="info" appearance="soft" :href="E::url('/manager/questions')" />
                                <x-kole::button :label="$x('edit')" icon="pencil" size="small" severity="warning" appearance="soft" :data-kl-toast="$soon($x('edit'))" />
                                @include('pages.solutions.exams.manager._remove', ['path' => $s['id'].'/'.$e['id'], 'name' => $x($e['name']), 'label' => true])
                            </span>
                        </header>
                        <x-kole::table :label="$x('booklets')" :empty="! $e['booklets']" :empty-title="$x('noBooklets')" empty-icon="file-text">
                            <x-slot:header>
                                <th scope="col" class="is-center" {!! Css::attr(['width' => '3.5rem']) !!}>#</th>
                                <th scope="col">{{ $x('booklet') }}</th>
                                <th scope="col" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('status') }}</th>
                                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
                            </x-slot:header>
                            @foreach ($e['booklets'] as $b)
                                <tr>
                                    <td class="is-center">{{ $b['order'] }}</td>
                                    <td class="is-featured">{{ $x($b['name']) }}</td>
                                    <td><x-kole::status :label="$b['active'] ? $x('active') : $x('inactive')" :severity="$b['active'] ? 'success' : 'neutral'" /></td>
                                    <td class="kl-table-col-actions">
                                        <div class="kl-table-actions">
                                            <x-kole::row-action icon="pencil" :label="$x('edit')" severity="primary" :data-kl-toast="$soon($x('edit'))" />
                                            <x-kole::row-action icon="trash-2" :label="$x('delete')" severity="danger" method="post" :href="url(E::url('/manager/remove')).'?path='.$s['id'].'/'.$e['id'].'/'.$b['id']"
                                                                :confirm="$x('deleteText')" :confirm-title="$x('deleteTitle', ['name' => $x($b['name'])])" :confirm-label="$x('delete')" />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </x-kole::table>
                        <x-kole::button class="exams-add-booklet" :label="$x('newBooklet')" icon="circle-plus" size="small" appearance="text" :data-kl-toast="$soon($x('newBooklet'))" />
                    </section>
                @endforeach
            </x-kole::card>
        @endforeach
    </div>
</x-layouts.demo>
