{{-- Date in ISO (YYYY-MM-DD) with the browser's own picker: <x-kole::date-field name="due_date" label="Vencimento" :value="$bill->due_date?->format('Y-m-d')" />. Takes every text-field prop. --}}
<x-kole::text-field type="date" {{ $attributes }} />
