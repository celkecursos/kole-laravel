<?php

namespace Celke\Kole\Tests;

use Celke\Kole\Attachment;
use Celke\Kole\FieldTypes;

class FieldsTest extends TestCase
{
    public function test_masks_like_kole_react(): void
    {
        $this->assertSame('529.982.247-25', FieldTypes::applyMask('52998224725', '000.000.000-00'));
        $this->assertSame('(41) 3333-4444', FieldTypes::applyMask('4133334444', ['(00) 0000-0000', '(00) 00000-0000']));
        $this->assertSame('(41) 99999-8888', FieldTypes::applyMask('41999998888', ['(00) 0000-0000', '(00) 00000-0000']));
        $this->assertSame('abc1d23', FieldTypes::applyMask('abc-1d23', 'AAA0S00'));
    }

    public function test_brazilian_validation_tells_incomplete_from_invalid(): void
    {
        $this->assertSame('', FieldTypes::validate('cpf', '529.982.247-25'));
        $this->assertSame('CPF inválido', FieldTypes::validate('cpf', '529.982.247-24'));
        $this->assertSame('CPF incompleto', FieldTypes::validate('cpf', '529.982'));
        $this->assertSame('', FieldTypes::validate('cnpj', '11.222.333/0001-81'));
        $this->assertSame('', FieldTypes::validate('cnh', '02650306461'));
        $this->assertSame('', FieldTypes::validate('imei', '490154203237518'));
        $this->assertSame('', FieldTypes::validate('chassis', '9BWZZZ377VT004251'));
        $this->assertSame('', FieldTypes::validate('licensePlate', 'ABC1D23'));
        $this->assertSame('', FieldTypes::validate('phone', '(41) 3333-4444', 'fixed'));
        $this->assertNotSame('', FieldTypes::validate('phone', '(41) 3333-4444', 'mobile'));
        $this->assertSame('', FieldTypes::validate('cpf', ''));
    }

    public function test_typed_field_masks_the_value_and_warns_when_it_came_invalid(): void
    {
        $html = $this->render('<x-kole::cpf-field name="cpf" label="CPF" value="52998224724" />');
        $this->assertStringContainsString('value="529.982.247-24"', $html);
        $this->assertStringContainsString('data-kl-type="cpf"', $html);
        $this->assertStringContainsString('kl-field-msg--warning', $html);
        $this->assertStringContainsString('inputmode="numeric"', $html);

        $html = $this->render('<x-kole::phone-field name="phone" type="mobile" />');
        $this->assertStringContainsString('data-kl-phone="mobile"', $html);
        $this->assertStringContainsString('data-kl-mask="[&quot;(00) 00000-0000&quot;]"', $html);
    }

    public function test_select_becomes_the_list_unless_native(): void
    {
        $html = $this->render('<x-kole::select-field name="uf" :options="[\'PR\' => \'Paraná\']" with-search clear-button />');
        $this->assertStringContainsString('data-kl-select="true"', $html);
        $this->assertStringContainsString('data-kl-select-search="true"', $html);
        $this->assertStringContainsString('data-kl-clear="true"', $html);
        $this->assertStringNotContainsString('data-kl-select', $this->render('<x-kole::select-field name="uf" :options="[]" native />'));
        $this->assertStringContainsString('data-kl-clear="true"', $this->render('<x-kole::multi-state-field name="ufs" clear-button />'));
    }

    public function test_choice_group_sends_the_value(): void
    {
        $html = $this->render('<x-kole::choice-group name="period" :options="[\'day\' => \'Dia\', \'month\' => \'Mês\']" value="month" />');
        $this->assertStringContainsString('role="radiogroup"', $html);
        $this->assertStringContainsString('aria-checked="true"', $html);
        $this->assertStringContainsString('name="period" value="month"', $html);
    }

    public function test_search_field_keeps_the_record_not_the_text(): void
    {
        $html = $this->render('<x-kole::search-field name="manager_id" url="/people" :value="[\'value\' => 7, \'label\' => \'Ana\']" required />');
        $this->assertStringContainsString('data-url="/people"', $html);
        $this->assertStringContainsString('value="Ana"', $html);
        $this->assertStringContainsString('name="manager_id" value="7"', $html);
        $this->assertStringContainsString('data-kl-required', $html);
    }

    public function test_picklist_sends_the_selected_in_order(): void
    {
        $html = $this->render('<x-kole::picklist name="perms" :options="[\'a\' => \'A\', \'b\' => \'B\', \'c\' => \'C\']" :value="[\'c\', \'a\']" />');
        $this->assertSame(2, substr_count($html, 'name="perms[]"'));
        $this->assertMatchesRegularExpression('/name="perms\[\]" value="c">\s*<input type="hidden" name="perms\[\]" value="a"/', $html);
    }

    public function test_attachment_field_lists_the_saved_files(): void
    {
        $html = $this->render('<x-kole::attachment-field name="docs" :value="[[\'name\' => \'a.pdf\', \'size\' => 2048, \'type\' => \'application/pdf\', \'url\' => \'/f/a.pdf\']]" :max-size="1048576" />');
        $this->assertStringContainsString('name="docs[]"', $html);
        $this->assertStringContainsString('name="docs_keep[]" value="/f/a.pdf"', $html);
        $this->assertStringContainsString('2.0 KB', $html);
        $this->assertSame('1.5 KB', Attachment::bytes(1536));
        $this->assertSame('pdf', Attachment::kind('', 'x.PDF'));
        $this->assertSame('file-spreadsheet', Attachment::icon('application/vnd.ms-excel', 'r.xlsx'));
    }

    public function test_password_strength_and_confirmation(): void
    {
        $html = $this->render('<x-kole::password-field name="password" id="pw" strength :policy="[\'min\' => 10]" />');
        $this->assertStringContainsString('data-kl-strength="pw"', $html);
        $this->assertStringContainsString('data-kl-policy="{&quot;min&quot;:10}"', $html);
        $this->assertStringContainsString('data-kl-caps-warning', $html);
        $html = $this->render('<x-kole::password-field name="password_confirmation" match="pw" />');
        $this->assertStringContainsString('data-kl-match="pw"', $html);
        $this->assertStringContainsString('data-kl-match-message="As senhas não conferem"', $html);
    }
}
