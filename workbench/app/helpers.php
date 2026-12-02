<?php

use Illuminate\Support\HtmlString;
use Workbench\App\Docs\Text;

/*
| Shortcuts for the workbench pages, the same names as kole-react's demo:
| t('pages.alerts.title') and rich('pages.alerts.texts.x') (with `code`, <strong>…).
*/

if (! function_exists('t')) {
    function t(string $key, array $values = []): string
    {
        return Text::get($key, $values);
    }
}

if (! function_exists('rich')) {
    function rich(string $key, array $values = []): HtmlString
    {
        return Text::rich($key, $values);
    }
}

if (! function_exists('tc')) {
    /** A pt-BR sample text in the page's language (kole-react's `tc`): tc('Concedidas') → "Granted". */
    function tc(string $text): string
    {
        return \Workbench\App\Http\TranslateSamples::text($text, \Celke\Kole\Language::current());
    }
}

if (! function_exists('sample_events')) {
    /** The calendar examples' events, around today (kole-react's demo/docs/examples/calendar/events.ts). */
    function sample_events(): array
    {
        $at = fn (int $days, int $h = 0, int $m = 0) => now()->startOfDay()->addDays($days)->setTime($h, $m);

        return [
            ['id' => 1, 'title' => 'Reunião de vendas', 'start' => $at(0, 9), 'end' => $at(0, 10), 'color' => 'primary', 'category' => 'Reunião'],
            ['id' => 2, 'title' => 'Visita · Mercado Bom Preço', 'start' => $at(0, 9, 30), 'end' => $at(0, 11), 'color' => 'chart-4', 'category' => 'Visita'],
            ['id' => 3, 'title' => 'Entrega · Padaria Pão Dourado', 'start' => $at(1, 14), 'end' => $at(1, 16), 'color' => 'success', 'category' => 'Entrega'],
            ['id' => 4, 'title' => 'Promoção de Pix', 'start' => $at(-1), 'end' => $at(1, 23, 59), 'allDay' => true, 'color' => 'chart-2', 'category' => 'Marketing'],
            ['id' => 5, 'title' => 'Prazo · boletos', 'start' => $at(3), 'allDay' => true, 'color' => 'danger', 'category' => 'Financeiro'],
            ['id' => 6, 'title' => 'Treinamento da equipe', 'start' => $at(-2, 13), 'end' => $at(-2, 17), 'color' => 'primary', 'category' => 'Reunião'],
        ];
    }
}

if (! function_exists('portrait')) {
    /** URL of a generated SVG portrait (color + initials), kole-react demo's portrait(); served by /workbench-svg. */
    function portrait(string $color, string $initials): string
    {
        return '/workbench-svg/portrait?'.http_build_query(['c' => $color, 'i' => $initials]);
    }

    function portrait_svg(string $color, string $initials): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="480" height="640" viewBox="0 0 480 640"><rect width="480" height="640" fill="'.$color.'"/><circle cx="240" cy="250" r="110" fill="#fff" fill-opacity=".85"/><rect x="90" y="400" width="300" height="240" rx="150" fill="#fff" fill-opacity=".85"/><text x="240" y="275" font-family="Arial" font-size="72" font-weight="700" text-anchor="middle" fill="'.$color.'">'.e($initials).'</text></svg>';
    }
}

if (! function_exists('scene')) {
    /** URL of a generated SVG landscape (sky, sun and hills), kole-react demo's scene(). */
    function scene(string $sky, string $ground, string $sun = '#ffd27a'): string
    {
        return '/workbench-svg/scene?'.http_build_query(['sky' => $sky, 'ground' => $ground, 'sun' => $sun]);
    }

    function scene_svg(string $sky, string $ground, string $sun): string
    {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="400" viewBox="0 0 640 400"><defs><linearGradient id="c" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="'.$sky.'"/><stop offset="1" stop-color="#ffffff" stop-opacity=".55"/></linearGradient></defs><rect width="640" height="400" fill="'.$sky.'"/><rect width="640" height="400" fill="url(#c)"/><circle cx="470" cy="130" r="54" fill="'.$sun.'" fill-opacity=".9"/><path d="M0 300 C120 220 220 250 320 290 C420 330 520 230 640 270 L640 400 L0 400Z" fill="'.$ground.'" fill-opacity=".75"/><path d="M0 340 C140 290 260 330 380 350 C500 370 560 320 640 330 L640 400 L0 400Z" fill="'.$ground.'"/></svg>';
    }
}
