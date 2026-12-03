<div class="demo-grid-2">
    <x-kole::state-field name="uf" label="UF" value="PR" />
    <x-kole::text-field name="city" label="Cidade" placeholder="Curitiba" />
    <x-kole::state-field name="states" label="UFs de atuação" display="abbr" multiple :value="['PR', 'SC']" :placeholder="false" />
    <x-kole::person-type-field name="person_type" label="Tipo de pessoa" value="F" />
</div>
