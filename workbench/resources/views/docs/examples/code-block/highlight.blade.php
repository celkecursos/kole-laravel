@php
$php = <<<'PHP'
// total do pedido
public function total(Order $order): float
{
    return $order->items->sum(fn ($item) => $item->price * 2);
}
PHP;
$js = <<<'JS'
const response = await fetch('/api/orders');
if (response.ok) {
  console.log(await response.json());
}
JS;
@endphp
<div class="demo-stack" data-demo-highlight>
    <x-kole::code-block language="php" :code="$php" />
    <x-kole::code-block language="js" :code="$js" />
</div>
