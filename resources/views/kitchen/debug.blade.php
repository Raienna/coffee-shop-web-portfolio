<x-apps-layout title="DEBUG Kitchen & Bar">
    <div class="p-4 space-y-6">

        <h1 class="text-xl font-bold">DEBUG: Semua Order Masuk (Tanpa Filter)</h1>

        @foreach ($orders as $order)
            <div class="p-4 rounded border shadow bg-white dark:bg-gray-800 text-sm space-y-2">
                <div class="flex justify-between">
                    <div>
                        <span class="font-semibold">Order #{{ $order->id }}</span> -
                        <span>Meja: {{ $order->table->name ?? '-' }}</span> -
                        <span>Nama: {{ $order->customer_name }}</span>
                    </div>
                    <span class="text-gray-500">{{ $order->created_at->diffForHumans() }}</span>
                </div>

                <ul class="list-disc pl-6">
                    @foreach ($order->items as $item)
                        @php
                            $categoryName = $item->menu->category->name ?? '-';
                        @endphp
                        <li>
                            {{ $item->quantity }}x {{ $item->menu->name ?? '[?]' }} -
                            <span class="text-gray-500 italic">Kategori: {{ $categoryName }}</span> -
                            Status: <strong>{{ $item->status }}</strong>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

    </div>
</x-apps-layout>
