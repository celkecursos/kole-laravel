{{-- files: drag onto the field, paste (Ctrl+V) or pick; they go in attachments[] with the form --}}
<div data-wb-select-toast="Escolheu:">
    <x-kole::message-input files="attachments" :attachments="[
        ['id' => 'a', 'name' => 'contrato-transportadora.pdf', 'size' => 482000, 'type' => 'application/pdf'],
        ['id' => 'b', 'name' => 'freight-sheet.xlsx', 'size' => 96000, 'progress' => 60],
        ['id' => 'c', 'name' => 'meeting-video.mp4', 'error' => 'Maior que 20 MB'],
    ]">
        <x-slot:extraActions>
            <x-kole::dropdown-menu icon="plus" aria-label="Adicionar" severity="secondary" appearance="text" size="small" no-arrow direction="top" :items="[
                ['id' => 'attach', 'label' => 'Anexar arquivo', 'icon' => 'paperclip'],
                ['id' => 'docs', 'label' => 'Buscar nos documentos', 'icon' => 'file-search'],
            ]" />
        </x-slot:extraActions>
    </x-kole::message-input>
</div>
