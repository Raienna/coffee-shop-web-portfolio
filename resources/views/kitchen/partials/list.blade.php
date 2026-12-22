<script type="application/json">
{!! $orders->map(function ($order) {
    return [
        'id' => $order->id,
        'created_at' => $order->created_at->diffForHumans(),
        'customer_name' => $order->customer_name,
        'note' => $order->note,
        'table' => ['name' => $order->table->name ?? '-'],
        'serve_url' => route(request()->routeIs('kitchen.bar.*') ? 'kitchen.bar.serve' : 'kitchen.orders.serve', $order->id),
        'items' => $order->items->map(function ($item) {
            return [
                'id' => $item->id,
                'quantity' => $item->quantity,
                'menu' => ['name' => $item->menu->name ?? '-'],
                'options' => json_decode($item->options, true),
            ];
        })->values()
    ];
})->toJson(JSON_UNESCAPED_UNICODE) !!}
</script>
