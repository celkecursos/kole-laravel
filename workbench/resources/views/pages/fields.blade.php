{{-- kole-react demo/pages/Fields.tsx --}}
@php
    $payments = collect(['Pix', 'Boleto', 'Cartão de crédito', 'Cartão de débito', 'Transferência'])->mapWithKeys(fn ($p) => [$p => tc($p)]);
    $permissions = [
        t('pages.fields.texts.createOrder'),
        t('pages.fields.texts.editOrder'),
        t('pages.fields.texts.deleteOrder'),
        t('pages.fields.texts.approveDiscount'),
        t('pages.fields.texts.issueInvoice'),
        t('pages.fields.texts.manageCategories'),
        t('pages.fields.texts.viewReports'),
        t('pages.fields.texts.exportData'),
    ];
    $portrait = '/workbench-assets/img/portrait-ap-2.svg';
    $files = [
        'image' => ['name' => 'perfil.svg', 'size' => 17500, 'type' => 'image/svg+xml', 'url' => $portrait],
        'other' => ['name' => 'relatorio-final.xlsx', 'size' => 1482000, 'type' => 'application/vnd.ms-excel', 'url' => '#'],
        'withoutUrl' => ['name' => 'reuniao-gravada.mp4', 'size' => 0, 'type' => 'video/mp4'],
    ];
    $attachments = [
        ['name' => 'retrato-ana.svg', 'size' => 18432, 'type' => 'image/svg+xml', 'url' => $portrait],
        ['name' => 'proposta-comercial-2026.docx', 'size' => 254000, 'type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
    ];
@endphp
<x-layouts.demo :title="t('pages.fields.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.fields.title')" icon="pencil" breadcrumb />

        <x-block :title="t('pages.fields.sections.basicFields')" :description="t('pages.fields.texts.textIconErrorWarning')">
            <div class="demo-grid">
                <x-kole::text-field name="text" :label="t('pages.fields.texts.text')" :placeholder="t('pages.fields.texts.type')" :tooltip="t('pages.fields.texts.helpText')" />
                <x-kole::text-field name="icon" :label="t('pages.fields.texts.icon')" icon="search" :placeholder="t('pages.fields.texts.search')" />
                <x-kole::text-field name="required_error" :label="t('pages.fields.texts.requiredError')" required :error="t('pages.fields.texts.requiredField')" />
                <x-kole::text-field name="warning" :label="t('pages.fields.texts.warning')" :warning="t('pages.fields.texts.checkValueCorrect')" value="123" />
                <x-kole::text-field name="disabled" :label="t('pages.fields.texts.disabled')" disabled :value="t('pages.fields.texts.notEditable')" />
                <x-kole::text-field name="read_only" :label="t('pages.fields.texts.readOnly')" readonly :value="t('pages.fields.texts.readOnly')" />
                <x-kole::select-field name="payment" :label="t('pages.fields.texts.select')" :options="$payments" :placeholder="t('pages.fields.texts.paymentMethod')" />
            </div>
            <div class="demo-line">
                <x-kole::text-field name="inline" variant="inline" :label="t('pages.fields.texts.inline')" :placeholder="t('pages.fields.texts.value')" />
                <x-kole::select-field name="inline_payment" variant="inline" :label="t('pages.fields.texts.payment')" :options="$payments" :placeholder="t('pages.fields.texts.all')" />
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.choicesCheckboxes')">
            <div class="demo-line">
                <x-kole::choice-group name="period" :label="t('pages.fields.texts.segmented')" value="month"
                                      :options="['day' => t('pages.fields.texts.day'), 'week' => t('pages.fields.texts.week'), 'month' => t('pages.fields.texts.month')]" />
                <x-kole::choice-group name="radio" :label="t('pages.fields.texts.radio')" appearance="radio" value="a"
                                      :options="['a' => t('pages.fields.texts.option'), 'b' => t('pages.fields.texts.optionB')]" />
                <x-kole::checkbox-field name="checkbox" :label="t('pages.fields.texts.checkbox')" :value="true" />
                <x-kole::checkbox-field name="switch" :label="t('pages.fields.texts.switch')" appearance="switch" />
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.typedBrazilianFields')" :description="t('pages.fields.texts.maskPlaceholderValidationCome')">
            <div class="demo-grid">
                <x-kole::cpf-field name="cpf" :label="t('pages.fields.texts.cpf')" value="529.982.247-24" />
                <x-kole::cnpj-field name="cnpj" :label="t('pages.fields.texts.cnpj')" :tooltip="t('pages.fields.texts.test11222333')" />
                <x-kole::cpf-cnpj-field name="cpf_cnpj" :label="t('pages.fields.texts.cpfCnpj')" :tooltip="t('pages.fields.texts.maskChangesLength')" />
                <x-kole::email-field name="email" :label="t('pages.fields.texts.email')" />
                <x-kole::phone-field name="phone" :label="t('pages.fields.texts.phone')" :tooltip="t('pages.fields.texts.landlineMobile')" />
                <x-kole::phone-field name="mobile" type="mobile" :label="t('pages.fields.texts.mobile')" />
                <x-kole::license-plate-field name="plate" :label="t('pages.fields.texts.licensePlate')" :tooltip="t('pages.fields.texts.oldFormatMercosur')" />
                <x-kole::renavam-field name="renavam" :label="t('pages.fields.texts.renavam')" />
                <x-kole::chassis-field name="chassis" :label="t('pages.fields.texts.vin')" :tooltip="t('pages.fields.texts.test9bwzzz377vt004251')" />
                <x-kole::cnh-field name="cnh" :label="t('pages.fields.texts.driversLicenseCnh')" :tooltip="t('pages.fields.texts.test02650306461')" />
                <x-kole::imei-field name="imei" :label="t('pages.fields.texts.imei')" :tooltip="t('pages.fields.texts.test490154203237518')" />
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.domainStateCityPerson')" :description="t('pages.fields.texts.changingStateClearsSelected')">
            <div class="demo-grid">
                <x-kole::state-field name="uf" id="wb-uf" :label="t('pages.fields.texts.state')" value="PR" />
                <x-kole::city-field name="city" :label="t('pages.fields.texts.city')" state="wb-uf" :url="route('examples.cities')" :tooltip="t('pages.fields.texts.suggestionsPrSpGo')" />
                <x-kole::city-field name="city_free" :label="t('pages.fields.texts.cityFreeText')" state="wb-uf" :tooltip="t('pages.fields.texts.withoutSearchbystateAcceptsText')" />
                <x-kole::person-type-field name="person_type" :label="t('pages.fields.texts.personType')" value="F" />
                <x-kole::multi-state-field name="states" class="kl-col-2" :label="t('pages.fields.texts.statesServed')" display="abbr" :value="['PR', 'SC']" clear-button />
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.remoteSearch')" :description="t('pages.fields.texts.waitsTypingStopDiscards')">
            <div class="demo-grid-2">
                <x-kole::search-field name="employee" id="wb-employee" :label="t('pages.fields.texts.employeeCharge')" :url="route('examples.employees')"
                                      :placeholder="t('pages.fields.texts.typeName')" />
                <div class="demo-util-result">{{ t('pages.fields.texts.value2') }}<span data-wb-value-of="wb-employee">null</span></div>
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.password')">
            <div class="demo-grid-2">
                <x-kole::password-field name="current_password" :label="t('pages.fields.texts.currentPassword')" :tooltip="t('pages.fields.texts.loginNoMeterPolicy')" />
                <x-kole::password-field name="new_password" id="wb-new-password" :label="t('pages.fields.texts.newPassword')" strength
                                        :policy="['min' => 10, 'requireUppercase' => true, 'requireDigit' => true, 'requireSymbol' => true]" autocomplete="new-password" />
                <x-kole::password-field name="confirm_password" :label="t('pages.fields.texts.confirmNewPassword')" autocomplete="new-password"
                                        match="wb-new-password" :match-message="tc('As senhas não conferem')" />
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.picklist')" :description="t('pages.fields.texts.clickCtrlSeveralDouble')">
            <x-kole::picklist name="permissions" :label="t('pages.fields.texts.profilePermissions')" :source-label="t('pages.fields.texts.available')"
                              :target-label="tc('Concedidas')" filter :options="array_combine($permissions, $permissions)" :value="array_slice($permissions, 0, 2)" />
        </x-block>

        <x-block :title="t('pages.fields.sections.attachments')" :description="t('pages.fields.texts.clickAttachmentOpenViewer')">
            <x-kole::attachment-field name="documents" id="wb-documents" :label="t('pages.fields.texts.documents')" :value="$attachments"
                                      :max-size="5 * 1024 * 1024" accept="image/*,.pdf,.doc,.docx" />
            <div class="demo-line">
                <x-kole::button :label="t('pages.fields.texts.uploadAttachments')" icon="upload" severity="secondary" data-wb-upload="wb-documents"
                                data-title="{{ t('pages.fields.texts.simulatedUpload') }}"
                                data-detail="{{ t('pages.fields.texts.newFileSSession', ['n' => '{n}', 'v' => '{v}']) }}" />
            </div>
        </x-block>

        <x-block :title="t('pages.fields.sections.fileViewer')" :description="t('pages.fields.texts.imagesZoom0Fits')">
            <x-kole::choice-group id="wb-file" :label="t('pages.fields.texts.file')" value="image" data-wb-switch="wb-file-view"
                                  :options="['image' => t('pages.fields.texts.image'), 'other' => t('pages.fields.texts.spreadsheetNotRendered'), 'withoutUrl' => t('pages.fields.texts.noUrl')]" />
            @foreach ($files as $key => $file)
                <div class="wb-viewer-box" data-wb-file-view="{{ $key }}" @if ($key !== 'image') hidden @endif>
                    <x-kole::file-viewer :file="$file" />
                </div>
            @endforeach
        </x-block>

        <x-block :title="t('pages.fields.sections.issuesRevealedSave')" :description="t('pages.fields.texts.withoutTouchingFieldsClick')">
            <div class="demo-line">
                <x-kole::button :label="t('pages.fields.texts.openForm')" icon="app-window" severity="secondary" data-kl-open="wb-servant" data-wb-reset="wb-servant-form" />
            </div>
        </x-block>
    </div>

    {{-- kole-react's <Form layout="modal" entity="servidor">: trying to save reveals the issues --}}
    <x-kole::dialog id="wb-servant" :title="__('kole::messages.entity.create').' '.tc('servidor')" size="medium">
        <form id="wb-servant-form" class="kl-form-sections" data-wb-saved="{{ t('pages.fields.texts.employeeSaved') }}">
            <x-kole::form-section :legend="t('pages.fields.sections.identification')" icon="id-card" modal>
                <x-kole::cpf-field name="servant_cpf" :label="t('pages.fields.texts.cpf')" required />
                <x-kole::email-field name="servant_email" class="kl-col-2" :label="t('pages.fields.texts.email')" required />
                <x-kole::search-field name="servant_manager" class="kl-col-full" :label="t('pages.fields.texts.directManager')" required :url="route('examples.employees')" />
            </x-kole::form-section>
            <x-kole::form-section :legend="t('pages.fields.sections.documents')" icon="paperclip" modal>
                <x-kole::attachment-field name="appointment" class="kl-col-full" :label="t('pages.fields.texts.appointmentOrder')" :min="1" :multiple="false" />
            </x-kole::form-section>
        </form>
        <x-slot:footer>
            <div class="kl-form-footer">
                <span class="kl-form-footer-spacer"></span>
                <x-kole::button :label="__('kole::messages.common.cancel')" severity="secondary" data-kl-close />
                <x-kole::button type="submit" form="wb-servant-form" :label="__('kole::messages.common.save')" icon="save" />
            </div>
        </x-slot:footer>
    </x-kole::dialog>
</x-layouts.demo>
