@php $value = max(0, min(100, (int) request('import', 0))); @endphp
<div class="demo-stack-p">
    {{-- in the app: the import's progress, read by polling or a broadcast event --}}
    <x-kole::progress label="Importação da planilha" :value="$value" show-value="end" :color="$value === 100 ? 'success' : 'primary'" appearance="striped" :animated="$value > 0 && $value < 100" />
    <div class="demo-line">
        <x-kole::button label="Importar" icon="upload" appearance="outline" :href="'?import='.min(100, $value + 25).'#progress'" />
        <x-kole::button label="Recomeçar" appearance="text" href="?import=0#progress" />
    </div>
</div>
