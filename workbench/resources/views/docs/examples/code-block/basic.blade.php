<div class="demo-stack">
    <x-kole::code-block language="php" :code="'$total = $order->items->sum(fn ($item) => $item->price * $item->quantity);'" />
    <x-kole::code-block language="sql" :copyable="false" :code="'select id, name from customers where active = 1 order by name;'" />
    <x-kole::code-block language="bash" wrap-lines :code="'php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan queue:restart'" />
</div>
