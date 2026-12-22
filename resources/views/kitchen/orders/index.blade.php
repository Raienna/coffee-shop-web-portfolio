<x-kitchen-layout :title="$title">
    <div class="max-w-4xl mx-auto space-y-6 py-10">
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        <p class="text-gray-600 dark:text-gray-400">Daftar pesanan {{ strtolower($title) }} yang belum selesai.</p>

        @forelse ($orders as $order)
            <div class="border rounded-lg bg-white dark:bg-gray-900 shadow p-4 space-y-3">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="font-semibold">Meja: {{ $order->table->name ?? '-' }}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Nama: {{ $order->customer_name ?? '-' }}</p>
                        @if($order->note)
                            <p class="text-sm text-gray-500 italic">Catatan: {{ $order->note }}</p>
                        @endif
                    </div>
                    <span class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</span>
                </div>

                <ul class="list-disc pl-5 text-sm text-gray-800 dark:text-gray-200">
                    @foreach ($order->items as $item)
                        <li>
                            {{ $item->quantity }}x {{ $item->menu->name }}
                            @if ($item->options)
                                @php $opts = json_decode($item->options, true); @endphp
                                @if (isset($opts['name']))
                                    ({{ $opts['name'] }})
                                @endif
                            @endif
                            - <span class="text-xs text-gray-500">Status: {{ $item->status }}</span>
                        </li>
                    @endforeach
                </ul>

                <form method="POST" action="{{ route($type === 'bar' ? 'kitchen.bar.serve' : 'kitchen.orders.serve', $order->id) }}">
                    @csrf
                    <button class="bg-green-600 text-white text-xs px-3 py-1 rounded hover:bg-green-700">
                        Tandai Selesai
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center text-gray-500 py-10">
                Tidak ada pesanan untuk ditampilkan.
            </div>
        @endforelse
    </div>
</x-kitchen-layout>
