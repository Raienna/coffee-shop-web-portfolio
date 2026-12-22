<x-admin-layout title="Laporan Pesanan">
<div class="p-6">
    <div class="space-y-8">

        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Laporan Pesanan</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">laporan penjualan coffee shop</p>
        </div>

        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari</label>
                <input type="date" name="start_date" value="{{ request('start_date', $start->format('Y-m-d')) }}"
                    class="w-full px-3 py-2 rounded-lg bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 transition-colors duration-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai</label>
                <input type="date" name="end_date" value="{{ request('end_date', $end->format('Y-m-d')) }}"
                    class="w-full px-3 py-2 rounded-lg bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 transition-colors duration-300">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-800 text-white px-4 py-2 rounded-lg shadow transition duration-300">
                    🔍 Tampilkan
                </button>
            </div>
        </form>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 p-6 rounded-xl shadow dark:shadow-lg space-y-2 transition-colors duration-300">
            <p class="text-sm text-gray-700 dark:text-gray-300">Total Pesanan: <strong class="text-gray-900 dark:text-gray-100">{{ $totalOrders }}</strong></p>
            <p class="text-sm text-gray-700 dark:text-gray-300">Total Pendapatan: <strong class="text-green-600 dark:text-green-400">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</strong></p>
        </div>

        <div class="overflow-x-auto bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow dark:shadow-lg rounded-xl transition-colors duration-300">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Meja</th>
                        <th class="px-4 py-3 text-left font-semibold">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold">Item</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $order->table->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">{{ $order->customer_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                <ul class="list-disc pl-4 space-y-1">
                                    @foreach ($order->items as $item)
                                        <li>
                                            {{ $item->quantity }}x {{ $item->menu->name ?? '-' }}
                                            @php $opts = json_decode($item->options, true); @endphp
                                            @if (!empty($opts['name']))
                                                ({{ $opts['name'] }})
                                            @endif
                                            - <span class="text-xs text-gray-500 dark:text-gray-400">[{{ $item->status }}]</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    // Koleksi semua status item
                                    $itemStatuses = collect($order->items)->pluck('status')->unique();
                                    $orderStatus = $itemStatuses->count() === 1 && $itemStatuses->first() === 'done' 
                                                    ? 'done' 
                                                    : 'pending';
                                @endphp

                                @if($orderStatus === 'done')
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                        bg-green-100 text-green-800 dark:bg-green-700 dark:text-green-100">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                        bg-yellow-100 text-yellow-800 dark:bg-yellow-700 dark:text-yellow-100">
                                        Belum
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-gray-900 dark:text-gray-100 font-medium">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-8 text-gray-500 dark:text-gray-400">Tidak ada data pesanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
</x-admin-layout>
