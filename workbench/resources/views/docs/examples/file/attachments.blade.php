@php
    // already saved on the server: comes with a url (the viewer opens the image)
    $saved = [
        ['name' => 'logo-loja.svg', 'size' => 1840, 'type' => 'image/svg+xml', 'url' => '/workbench-assets/img/logo-loja.svg'],
        ['name' => 'contrato-social.pdf', 'size' => 482000, 'type' => 'application/pdf'],
    ];
@endphp
{{-- new files go in documents[]; the saved ones that stay go in documents_keep[] --}}
<div class="demo-stack-p">
    <x-kole::attachment-field name="documents" id="ex-documents" label="Documentos da empresa" accept="image/*,.pdf"
                              :max-size="5 * 1024 * 1024" tooltip="Imagens ou PDF, até 5 MB cada." :value="$saved" />
    <div class="demo-line">
        <x-kole::button label="Enviar" icon="upload" severity="secondary" data-wb-upload="ex-documents"
                        data-title="Upload simulado" data-detail="{n} arquivo(s) novo(s)" />
    </div>
</div>
