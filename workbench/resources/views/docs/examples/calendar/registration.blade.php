{{-- dragging over empty slots picks the range; a click, the half hour; the page's script opens the form --}}
<div data-wb-schedule>
    <x-kole::calendar id="ex-schedule" label="Agenda" view="week" selectable day-click />
    <x-kole::dialog id="ex-event" title="Novo evento" icon="calendar" size="medium">
        <form id="ex-event-form" class="kl-form-sections" data-wb-event-form novalidate>
            <x-kole::form-section legend="Evento" icon="calendar" :columns="3" modal>
                <x-kole::text-field name="title" class="kl-col-full" label="Título" required />
                <x-kole::select-field name="category" label="Categoria" :placeholder="false" :options="[
                    'Reunião' => 'Reunião', 'Visita' => 'Visita', 'Entrega' => 'Entrega', 'Ligação' => 'Ligação', 'Financeiro' => 'Financeiro', 'Marketing' => 'Marketing',
                ]" />
                <x-kole::select-field name="repeat" class="kl-col-2" label="Repete" :placeholder="false" :options="[
                    'none' => 'Não repete', 'daily' => 'Todo dia', 'weekdays' => 'Dias úteis (segunda a sexta)', 'weekly' => 'Toda semana', 'monthly' => 'Todo mês', 'yearly' => 'Todo ano',
                ]" />
                <x-kole::checkbox-field name="all_day" class="kl-col-full" appearance="switch" label="Dia inteiro" />
                <x-kole::date-field name="date" label="Data" required />
                <x-kole::text-field name="start" type="time" label="Início" data-wb-time />
                <x-kole::text-field name="end" type="time" label="Fim" data-wb-time />
            </x-kole::form-section>
        </form>
        <x-slot:footer>
            <div class="kl-form-footer">
                <x-kole::button label="Excluir" icon="trash-2" severity="danger" appearance="text" hidden data-wb-event-delete />
                <span class="kl-form-footer-spacer"></span>
                <x-kole::button :label="__('kole::messages.common.cancel')" severity="secondary" data-kl-close />
                <x-kole::button type="submit" form="ex-event-form" :label="__('kole::messages.common.save')" icon="save" />
            </div>
        </x-slot:footer>
    </x-kole::dialog>
</div>
