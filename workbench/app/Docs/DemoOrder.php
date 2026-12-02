<?php

namespace Workbench\App\Docs;

use Celke\Kole\FieldTypes;

/**
 * The order being written on /orders/new (kole-react's demo/pages/OrderForm.tsx). Each menu item is
 * its own form; the draft lives in the session, so moving between the forms keeps what was saved.
 */
class DemoOrder
{
    public const FORMS = [
        'customer' => ['route' => '/orders/new', 'label' => 'pages.newOrder.texts.customerDelivery', 'icon' => 'user'],
        'items' => ['route' => '/orders/new/items', 'label' => 'pages.newOrder.texts.itemsAmounts', 'icon' => 'shopping-cart'],
        'payment' => ['route' => '/orders/new/payment', 'label' => 'pages.newOrder.texts.paymentDeadlines', 'icon' => 'wallet'],
    ];

    /** value => [dictionary key, price] */
    public const PRODUCTS = [
        'arroz' => ['type1Rice5', 27.9], 'feijao' => ['pintoBeans1Kg', 8.49], 'cafe' => ['roastedCoffee500G', 18.9],
        'detergente' => ['mildDetergent500Ml', 2.79], 'papel' => ['a4PaperReam500', 32.5], 'caneta' => ['ballpointPenBox50', 44.0],
    ];

    public static function draft(): array
    {
        return session('demo.order', [
            'personType' => 'J', 'document' => '', 'customer' => '', 'email' => '', 'phone' => '',
            'cep' => '', 'uf' => 'PR', 'city' => '', 'street' => '', 'number' => '', 'complement' => '', 'district' => '',
            'discount' => null, 'shipping' => null,
            'payment' => 'pix', 'installments' => '1', 'due' => '', 'paid' => false,
            'orderDate' => now()->toDateString(), 'delivery' => '', 'time' => '', 'carrier' => null, 'notes' => '',
            'items' => [
                ['id' => 1, 'product' => 'type1Rice5', 'quantity' => 10, 'price' => 27.9],
                ['id' => 2, 'product' => 'roastedCoffee500G', 'quantity' => 6, 'price' => 18.9],
            ],
        ]);
    }

    public static function save(array $draft): void
    {
        session()->put('demo.order', $draft);
    }

    public static function subtotal(array $d): float
    {
        return array_sum(array_map(fn ($i) => $i['quantity'] * $i['price'], $d['items']));
    }

    public static function total(array $d): float
    {
        return max(0, self::subtotal($d) - (float) ($d['discount'] ?? 0) + (float) ($d['shipping'] ?? 0));
    }

    /** The problems of each form (field => message), like the React page's `errors`. */
    public static function errors(array $d): array
    {
        $doc = FieldTypes::isCpf((string) $d['document']) || FieldTypes::isCnpj((string) $d['document']);

        return [
            'customer' => array_filter([
                'customer' => trim((string) $d['customer']) === '' ? tc($d['personType'] === 'J' ? 'Informe a razão social.' : 'Informe o nome do cliente.') : null,
                'document' => $doc ? null : tc('Informe um CPF ou CNPJ válido.'),
            ]),
            'items' => array_filter(['items' => $d['items'] ? null : tc('Adicione pelo menos um item.')]),
            'payment' => array_filter([
                'delivery' => ! $d['delivery'] ? tc('Informe a previsão de entrega.') : ($d['delivery'] < $d['orderDate'] ? tc('A entrega deve ser depois da data do pedido.') : null),
            ]),
        ];
    }
}
