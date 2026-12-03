<x-kole::error-screen full-screen="contained" code="500" color="danger" title="Algo deu errado do nosso lado" icon="triangle-alert">
    Já fomos avisados. Tente de novo em alguns minutos.
    <x-slot:actions><x-kole::button label="Tentar de novo" icon="refresh-cw" /></x-slot:actions>
    {{-- detail: the identifier for support to find the error --}}
    <x-slot:detail>Código do erro: 7f3a-91c2</x-slot:detail>
</x-kole::error-screen>
