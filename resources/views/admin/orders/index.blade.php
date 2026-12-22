<x-admin-layout>
    <div class="max-w-4xl mx-auto px-4 py-6">
        <h1 class="text-3xl font-bold mb-4 ">📦 Daftar Pesanan</h1>
        <div class="mb-6 bg-indigo-400 dark:bg-indigo-800 px-4 py-3 rounded-lg shadow-lg text-lg font-semibold">
            🧾 Total Pesanan: {{ $totalOrders }}
        </div>

        @foreach($orders as $order)
            <div class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 rounded-xl shadow-md p-6 mb-6">
                {{-- Header: Nama, Total, Status --}}
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-lg font-semibold">👤 {{ $order->customer_name }}</p>
                        <p>Total: 
                            <span class="font-medium">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </span>
                        </p>
                        <p>status: <x-status-badge :status="$order->status" /></p>
                        

                    </div>

                    {{-- Form Ubah Status --}}
                    <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="bg-gray-100 dark:bg-gray-900 border border-gray-600 rounded px-2 py-1 text-sm">
                            @foreach(['waiting', 'processing', 'done'] as $status)
                                <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        <button class="bg-green-600 hover:bg-green-700 text-sm px-3 py-1 rounded">
                            Update
                        </button>
                    </form>
                </div>

                {{-- Rincian Item --}}
                <div class="border-t border-gray-700 pt-4">
                    <p class="font-semibold mb-2">🍽️ Rincian Pesanan:</p>
                    <ul class="space-y-3 text-sm">
                        @foreach($order->items as $item)
                            <li>
                                <div class="flex justify-between">
                                    <span>{{ $item->menu->name }} ({{ $item->quantity }}x)</span>
                                    <span>Rp{{ number_format($item->menu->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</x-admin-layout>
