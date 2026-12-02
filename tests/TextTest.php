<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Text;
use Illuminate\Support\Carbon;

/** Celke\Kole\Text: the same results as kole-react's utils (text.ts, dates.ts, time.ts, entity.ts). */
class TextTest extends TestCase
{
    public function test_numbers_and_amounts_in_words(): void
    {
        $this->assertSame('mil e quinhentos', Text::numberToWords(1500));
        $this->assertSame('um milhão duzentos e trinta e quatro mil quinhentos e sessenta e sete', Text::numberToWords(1234567));
        $this->assertSame('cem', Text::numberToWords(100));
        $this->assertSame('menos dez', Text::numberToWords(-10));
        $this->assertSame('mil e quinhentos reais e cinquenta centavos', Text::currencyToWords(1500.5));
        $this->assertSame('dois milhões de reais', Text::currencyToWords(2_000_000));
        $this->assertSame('um real', Text::currencyToWords(1));
    }

    public function test_lists_and_names(): void
    {
        $this->assertSame('A, B e C', Text::joinList(['A', ' B', 'C '], 'pt-BR'));
        $this->assertSame('A, B, and C', Text::joinList(['A', 'B', 'C'], 'en'));
        $this->assertSame('A y B', Text::joinList(['A', 'B'], 'es'));
        $this->assertSame('Gabrielly Ribeiro Da Silva', Text::properName('GABRIELLY RIBEIRO DA SILVA'));
        $this->assertSame('educacao infantil', Text::normalize('Educação Infantil'));
        $this->assertSame('Ficha- Cliente-Fornecedor -X-', Text::fileName('Ficha: Cliente/Fornecedor "X"'));
    }

    public function test_dates_and_titles(): void
    {
        $this->assertNull(Text::parseBrDate('31/02/2026'));
        $this->assertSame('2026-02-28', Text::parseBrDate('28/02/2026')->toDateString());

        app()->setLocale('en');
        $now = Carbon::parse('2026-11-30 12:00');
        $this->assertSame('5 min ago', Text::relativeTime($now->copy()->subMinutes(5), $now));
        $this->assertSame('yesterday', Text::relativeTime($now->copy()->subHours(26), $now));
        $this->assertSame('in 3 days', Text::relativeTime($now->copy()->addDays(3), $now));
        $this->assertSame('New vehicle', Text::entityTitle('vehicle', 'create'));
        $this->assertSame('Firmar contrato', Text::entityTitle(['name' => 'contrato', 'create' => 'Firmar contrato'], 'create'));
    }
}
