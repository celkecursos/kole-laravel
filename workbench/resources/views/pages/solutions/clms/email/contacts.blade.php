{{-- kole-react demo/pages/solutions/clms/Email.tsx (Contacts): two forms in tabs; the server validates and the tab with errors comes back open --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $machines = array_map(fn ($m) => ['value' => $m['id'], 'label' => $x($m['id'])], C::MACHINES);
    $active = $errors->getBag('move')->any() ? 'move' : 'import';
@endphp
<x-clms.layout :title="$x('contacts')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('contacts')" icon="user" breadcrumb>{{ $x('contactsText') }}</x-kole::page-header>
        <x-kole::card>
            <x-kole::tabs id="clms-contacts" :label="$x('contacts')" :active="$active" :tabs="[
                ['value' => 'import', 'label' => $x('importContacts'), 'icon' => 'upload'],
                ['value' => 'move', 'label' => $x('moveContacts'), 'icon' => 'arrow-right'],
            ]">
                <x-kole::tab value="import">
                    <form class="clms-form clms-form--2 clms-tab-body" method="post" action="{{ url(C::url('/email/contacts/import')) }}" enctype="multipart/form-data" novalidate>
                        <div class="clms-form-full">
                            <x-kole::attachment-field name="file" :label="$x('csvFile')" :tooltip="$x('csvHint')" accept=".csv,text/csv" :multiple="false" bag="import" />
                        </div>
                        <x-kole::select-field name="target" :data-kl-required-message="$x('chooseMachine')" :label="$x('targetMachine')" required :options="$machines" :value="old('target')" bag="import" />
                        <x-kole::select-field name="tag" :label="$x('applyTag')" clear-button :options="array_map(fn ($t) => ['value' => $t['id'], 'label' => $x($t['id'])], C::TAGS)" :value="old('tag')" bag="import" />
                        <div class="clms-form-actions clms-form-full">
                            @csrf
                            <x-kole::button type="submit" :label="$x('importButton')" icon="upload" />
                        </div>
                    </form>
                </x-kole::tab>
                <x-kole::tab value="move">
                    <form class="clms-form clms-form--2 clms-tab-body" method="post" action="{{ url(C::url('/email/contacts/move')) }}" novalidate>
                        <x-kole::select-field name="source" :data-kl-required-message="$x('chooseMachine')" :label="$x('sourceMachine')" required :options="$machines" :value="old('source')" bag="move" />
                        <x-kole::select-field name="dest" :data-kl-required-message="$x('chooseMachine')" :label="$x('targetMachine')" required :options="$machines" :value="old('dest')" bag="move" />
                        <div class="clms-form-actions clms-form-full">
                            @csrf
                            <x-kole::button type="submit" :label="$x('moveButton')" icon="arrow-right" />
                        </div>
                    </form>
                </x-kole::tab>
            </x-kole::tabs>
        </x-kole::card>
    </div>
</x-clms.layout>
