<?php

namespace Workbench\App\Docs;

/** Sample data of the demo pages — kole-react's demo/pages/data.ts. */
class DemoData
{
    public const CUSTOMERS = [
        'Mercado Bom Preço', 'Padaria Pão Dourado', 'Farmácia Vida Plena', 'Construtora Alicerce', 'Loja Casa & Cia',
        'Restaurante Sabor Caseiro', 'Auto Peças Rota Sul', 'Papelaria Ponto Final', 'Clínica Bem-Estar', 'Distribuidora Litoral',
    ];

    public const PAYMENTS = ['Pix', 'Boleto', 'Cartão de crédito', 'Cartão de débito', 'Transferência'];

    public const UFS = ['PR', 'SP', 'RJ', 'MG', 'SC', 'GO', 'DF', 'BA'];

    public const STATUSES = ['Aguardando pagamento', 'Pago', 'Enviado', 'Entregue', 'Cancelado'];

    public const SEVERITY = ['Aguardando pagamento' => 'warning', 'Pago' => 'info', 'Enviado' => 'neutral', 'Entregue' => 'success', 'Cancelado' => 'danger'];

    /** @return list<array{id:int,number:string,customer:string,uf:string,items:int,total:float,payment:string,delivery:string,status:string}> */
    public static function orders(): array
    {
        return array_map(fn (int $i) => [
            'id' => $i + 1,
            'number' => 'PED-2026-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
            'customer' => self::CUSTOMERS[($i * 3) % count(self::CUSTOMERS)],
            'uf' => self::UFS[$i % count(self::UFS)],
            'items' => 1 + (($i * 7) % 24),
            'total' => 89.9 + fmod($i * 1279.37, 18000),
            'payment' => self::PAYMENTS[($i * 7) % count(self::PAYMENTS)],
            'delivery' => sprintf('2026-%02d-%02d', ($i % 12) + 1, ($i % 27) + 1),
            'status' => self::STATUSES[($i * 3) % count(self::STATUSES)],
        ], range(0, 56));
    }

    public static function options(array $values): array
    {
        return array_map(fn ($v) => ['value' => $v, 'label' => $v], $values);
    }

    public static function categories(): array
    {
        $rows = [
            ['Alimentos', 'ALI', 'Mercearia, frios e laticínios', 312, true], ['Bebidas', 'BEB', 'Sucos, refrigerantes e águas', 148, true],
            ['Limpeza', 'LIM', 'Produtos de limpeza doméstica', 96, true], ['Higiene', 'HIG', 'Higiene pessoal e cosméticos', 121, true],
            ['Papelaria', 'PAP', 'Material de escritório e escolar', 87, true], ['Eletrônicos', 'ELE', 'Acessórios e pequenos eletrônicos', 54, true],
            ['Utilidades', 'UTI', 'Utensílios para casa e cozinha', 73, true], ['Ferramentas', 'FER', 'Ferramentas manuais e elétricas', 41, false],
            ['Pet', 'PET', 'Rações e acessórios para animais', 38, true], ['Jardinagem', 'JAR', 'Sementes, vasos e adubos', 19, false],
            ['Brinquedos', 'BRI', 'Brinquedos e jogos', 27, true], ['Embalagens', 'EMB', 'Caixas, sacolas e fitas', 64, true],
        ];

        return array_map(fn ($r, $i) => ['id' => $i + 1, 'name' => $r[0], 'code' => $r[1], 'description' => $r[2], 'products' => $r[3], 'active' => $r[4]], $rows, array_keys($rows));
    }

    public static function paymentMethods(): array
    {
        $rows = [
            ['Pix', 'À vista', 0, 0], ['Dinheiro', 'À vista', 0, 0], ['Cartão de débito', 'À vista', 1.39, 1],
            ['Cartão de crédito à vista', 'À vista', 2.99, 30], ['Cartão de crédito parcelado', 'A prazo', 4.59, 30],
            ['Boleto bancário', 'À vista', 1.5, 2], ['Boleto a prazo (30 dias)', 'A prazo', 1.5, 30], ['Transferência (TED)', 'À vista', 0, 1],
            ['Vale-alimentação', 'À vista', 3.5, 30], ['Crediário próprio', 'A prazo', 0, 60],
        ];

        return array_map(fn ($r, $i) => ['id' => $i + 1, 'name' => $r[0], 'type' => $r[1], 'fee' => $r[2], 'due' => $r[3]], $rows, array_keys($rows));
    }

    public static function states(): array
    {
        $rows = [
            ['AC', 'Acre', 'Norte', 'Rio Branco'], ['AL', 'Alagoas', 'Nordeste', 'Maceió'], ['AM', 'Amazonas', 'Norte', 'Manaus'],
            ['BA', 'Bahia', 'Nordeste', 'Salvador'], ['CE', 'Ceará', 'Nordeste', 'Fortaleza'], ['DF', 'Distrito Federal', 'Centro-Oeste', 'Brasília'],
            ['ES', 'Espírito Santo', 'Sudeste', 'Vitória'], ['GO', 'Goiás', 'Centro-Oeste', 'Goiânia'], ['MA', 'Maranhão', 'Nordeste', 'São Luís'],
            ['MG', 'Minas Gerais', 'Sudeste', 'Belo Horizonte'], ['PA', 'Pará', 'Norte', 'Belém'], ['PR', 'Paraná', 'Sul', 'Curitiba'],
            ['RJ', 'Rio de Janeiro', 'Sudeste', 'Rio de Janeiro'], ['RS', 'Rio Grande do Sul', 'Sul', 'Porto Alegre'],
            ['SC', 'Santa Catarina', 'Sul', 'Florianópolis'], ['SP', 'São Paulo', 'Sudeste', 'São Paulo'],
        ];

        return array_map(fn ($r, $i) => ['id' => $i + 1, 'abbr' => $r[0], 'name' => $r[1], 'region' => $r[2], 'capital' => $r[3]], $rows, array_keys($rows));
    }

    public static function cities(): array
    {
        $rows = [
            ['Maringá', 'PR', 409657, false], ['Ponta Grossa', 'PR', 358371, false], ['Cascavel', 'PR', 348051, false],
            ['Foz do Iguaçu', 'PR', 285415, false], ['São Paulo', 'SP', 11451999, true], ['Campinas', 'SP', 1139047, false],
            ['Rio de Janeiro', 'RJ', 6211223, true], ['Niterói', 'RJ', 481758, false], ['Belo Horizonte', 'MG', 2315560, true],
            ['Uberlândia', 'MG', 713224, false], ['Curitiba', 'PR', 1773718, true], ['Londrina', 'PR', 555937, false],
            ['Goiânia', 'GO', 1437366, true], ['Brasília', 'DF', 2817381, true], ['Salvador', 'BA', 2417678, true],
        ];

        return array_map(fn ($r, $i) => ['id' => $i + 1, 'name' => $r[0], 'uf' => $r[1], 'population' => $r[2], 'capital' => $r[3]], $rows, array_keys($rows));
    }
}
