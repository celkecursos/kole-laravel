@php
    $days = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    $hours = ['8h', '10h', '12h', '14h', '16h', '18h'];
    $base = [12, 18, 34, 22, 26, 31];
    $values = [];
    foreach ($hours as $h => $time) {
        foreach ($days as $d => $day) {
            $values[] = ['row' => $time, 'column' => $day, 'value' => (int) round($base[$h] * ($d === 5 ? 0.6 : 1 + $d * 0.05))];
        }
    }
@endphp
<x-kole::heatmap title="Pedidos por hora e dia" description="Quanto mais escura a célula, mais pedidos. Picos no almoço e no fim da tarde."
                 :rows="$hours" :columns="$days" :values="$values" unit="pedidos" rows-label="Hora" />
