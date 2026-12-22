@php
    $isBar = request()->routeIs('kitchen.bar.*');
    $minumanCategoryId = \App\Models\Category::whereRaw('LOWER(name) = ?', ['minuman'])->first()?->id ?? 0;

    $ordersArray = $orders->map(function ($order) use ($isBar, $minumanCategoryId) {
        $filteredItems = $order->items->filter(function ($item) use ($isBar, $minumanCategoryId) {
            $menu = $item->menu;
            if (! $menu || $item->status === 'done') return false;

            return $isBar
                ? $menu->category_id === $minumanCategoryId
                : $menu->category_id !== $minumanCategoryId;
        });

        if ($filteredItems->isEmpty()) return null;

        return [
            'id' => $order->id,
            'created_at' => $order->created_at->diffForHumans(),
            'customer_name' => $order->customer_name,
            'note' => $order->note,
            'table' => ['name' => $order->table->name ?? '-'],
            'serve_url' => route($isBar ? 'kitchen.bar.serve' : 'kitchen.orders.serve', $order->id),
            'items' => $filteredItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'quantity' => $item->quantity,
                    'menu' => ['name' => $item->menu->name ?? '-'],
                    'options' => json_decode($item->options, true),
                ];
            })->values()
        ];
    })->filter()->values();
@endphp

<div x-data="orderPolling({{ $ordersArray->toJson() }})" x-init="init()" class="space-y-4">

    <template x-if="orders.length === 0">
        <div class="text-gray-500 text-sm text-center py-10 dark:text-gray-400">
            Belum ada pesanan.
        </div>
    </template>

    <template x-for="order in orders" :key="order.id">
        <div class="border p-4 rounded-lg bg-white dark:bg-gray-800 shadow space-y-2">
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-base" x-text="'Meja: ' + (order.table?.name ?? '-')"></h2>
                <span class="text-xs text-gray-400" x-text="order.created_at"></span>
            </div>

            <div class="text-sm text-gray-700 dark:text-gray-300">
                <strong x-text="'Nama: ' + (order.customer_name ?? '-')"></strong><br>
                <span x-text="'Catatan: ' + (order.note ?? '-')"></span>
            </div>

            <ul class="pl-4 list-disc text-sm text-gray-800 dark:text-gray-200">
                <template x-for="item in order.items" :key="item.id">
                    <li x-text="item.quantity + 'x ' + item.menu.name + (item.options?.name ? ' (' + item.options.name + ')' : '')"></li>
                </template>
            </ul>

            <form :action="order.serve_url" method="POST">
                @csrf
                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white text-xs px-3 py-1 rounded"
                >
                    Tandai Selesai
                </button>
            </form>
        </div>
    </template>
</div>
