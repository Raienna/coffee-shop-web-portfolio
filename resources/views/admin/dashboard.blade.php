<x-admin-layout>

<div x-data="dashboard()" x-init="init()" class="p-6 space-y-8 min-h-screen">
    
    {{-- Welcome Header --}}
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 dark:from-blue-700 dark:to-purple-700 rounded-2xl p-6 text-white shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Dashboard Admin</h1>
                <p class="text-blue-100 dark:text-blue-200">Selamat datang kembali! Kelola coffee shop Anda dengan mudah.</p>
            </div>
            <div class="hidden md:flex items-center space-x-4">
                <div class="text-right">
                    <p class="text-sm text-blue-100 dark:text-blue-200">Hari ini</p>
                    <p class="text-xl font-semibold" x-text="getCurrentDate()"></p>
                </div>
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Cards Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Total Orders Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Pesanan Hari Ini</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalOrders }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">
                            <i class="fas fa-arrow-up mr-1"></i>
                            +12% dari kemarin
                        </span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-shopping-cart text-2xl text-blue-600 dark:text-blue-400"></i>
                </div>
            </div>
        </div>

        {{-- Total Revenue Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Pendapatan</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">Rp {{ number_format($totalRevenue,0,',','.') }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-green-500 text-sm font-medium">
                            <i class="fas fa-arrow-up mr-1"></i>
                            +8% dari kemarin
                        </span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-green-100 dark:bg-green-900 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-2xl text-green-600 dark:text-green-400"></i>
                </div>
            </div>
        </div>

        {{-- Total Tables Card --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-gray-700 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Meja</h3>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $tables->count() }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-blue-500 text-sm font-medium">
                            <i class="fas fa-table mr-1"></i>
                            {{ $tables->where('status', 'available')->count() }} tersedia
                        </span>
                    </div>
                </div>
                <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-chair text-2xl text-purple-600 dark:text-purple-400"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Status Meja --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fas fa-table mr-3 text-blue-600 dark:text-blue-400"></i>
                Status Meja
            </h3>
            <div class="flex items-center space-x-4 text-sm">
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                    <span class="text-gray-600 dark:text-gray-400">Tersedia</span>
                </div>
                <div class="flex items-center">
                    <div class="w-3 h-3 bg-red-500 rounded-full mr-2"></div>
                    <span class="text-gray-600 dark:text-gray-400">Terisi</span>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-6 gap-3">
            @foreach ($tables as $table)
                <div x-data="{ pulse: {{ $table->status == 'occupied' ? 'true' : 'false' }} }" 
                     class="relative p-4 rounded-xl text-center font-semibold transition-all duration-300 transform hover:scale-105 cursor-pointer
                     {{ $table->status == 'available' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 hover:bg-green-200 dark:hover:bg-green-800' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 hover:bg-red-200 dark:hover:bg-red-800' }}"
                     :class="{ 'animate-pulse': pulse }"
                     @click="toggleTableStatus('{{ $table->id }}', '{{ $table->status }}')">
                    
                    <div class="flex flex-col items-center space-y-2">
                        <i class="fas fa-chair text-lg"></i>
                        <span class="text-sm font-bold">{{ $table->name }}</span>
                        <span class="text-xs opacity-75">
                            {{ $table->status == 'available' ? 'Tersedia' : 'Terisi' }}
                        </span>
                    </div>
                    
                    @if($table->status == 'occupied')
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-ping"></div>
                        <div class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                    <i class="fas fa-clock mr-3 text-orange-600 dark:text-orange-400"></i>
                    Pesanan Terbaru
                </h3>
                <button class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium transition-colors duration-200">
                    Lihat Semua
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Meja</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($recentOrders as $order)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($order->customer_name, 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $order->customer_name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                    <i class="fas fa-chair mr-1"></i>
                                    {{ $order->table->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm font-bold text-gray-900 dark:text-white">Rp {{ number_format($order->total_price,0,',','.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $overallStatus = $order->items->every(fn($i) => $i->status === 'done') ? 'done' : 'pending';
                                    $hasProcessing = $order->items->contains(fn($i) => $i->status === 'processing');
                                    $hasPending = $order->items->contains(fn($i) => $i->status === 'pending');
                                    
                                    if ($overallStatus === 'done') {
                                        $statusClass = 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200';
                                        $icon = 'fas fa-check';
                                        $statusText = 'Selesai';
                                    } elseif ($hasProcessing) {
                                        $statusClass = 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200';
                                        $icon = 'fas fa-spinner';
                                        $statusText = 'Diproses';
                                    } else {
                                        $statusClass = 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200';
                                        $icon = 'fas fa-clock';
                                        $statusText = 'Menunggu';
                                    }
                                @endphp
                                
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                                    <i class="{{ $icon }} mr-1"></i>
                                    {{ $statusText }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $order->created_at->format('H:i') }}
                                <br>
                                <span class="text-xs">{{ $order->created_at->format('d/m/Y') }}</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Menu Chart --}}
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                <i class="fas fa-chart-bar mr-3 text-green-600 dark:text-green-400"></i>
                Menu Terlaris
            </h3>
            <div class="flex items-center space-x-2">
                <button @click="chartType = 'bar'" 
                        :class="chartType === 'bar' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400'"
                        class="px-3 py-1 rounded-lg text-sm font-medium transition-colors duration-200">
                    Bar
                </button>
                <button @click="chartType = 'doughnut'; updateChart()" 
                        :class="chartType === 'doughnut' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400'"
                        class="px-3 py-1 rounded-lg text-sm font-medium transition-colors duration-200">
                    Donut
                </button>
            </div>
        </div>
        
        <div class="relative h-80">
            <canvas id="topMenuChart" class="w-full h-full"></canvas>
        </div>
        
        {{-- Chart Legend --}}
        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($topMenu->take(4) as $index => $item)
                <div class="flex items-center space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="w-4 h-4 rounded-full" style="background-color: {{ ['#3b82f6', '#10b981', '#f59e0b', '#ef4444'][$index] }}"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $item->menu->name ?? 'Unknown' }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $item->total_sold }} terjual</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function dashboard() {
    return {
        darkMode: localStorage.getItem('dark') === 'true',
        chartType: 'bar',
        chart: null,
        
        toggleDark() {
            this.darkMode = !this.darkMode;
            localStorage.setItem('dark', this.darkMode);
            document.documentElement.classList.toggle('dark', this.darkMode);
        },
        
        getCurrentDate() {
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            return new Date().toLocaleDateString('id-ID', options);
        },
        
        toggleTableStatus(tableId, currentStatus) {
            // Simulate table status toggle
            console.log(`Toggle table ${tableId} from ${currentStatus}`);
            // Here you would make an AJAX call to update table status
        },
        
        updateChart() {
            if (this.chart) {
                this.chart.destroy();
            }
            this.initChart();
        },
        
        initChart() {
            const ctx = document.getElementById('topMenuChart').getContext('2d');
            const isDark = document.documentElement.classList.contains('dark');
            
            const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'];
            
            this.chart = new Chart(ctx, {
                type: this.chartType,
                data: {
                    labels: @json($topMenu->map(fn($item) => $item->menu->name ?? 'Unknown')),
                    datasets: [{
                        label: 'Total Terjual',
                        data: @json($topMenu->pluck('total_sold')),
                        backgroundColor: this.chartType === 'bar' ? '#3b82f6' : colors,
                        borderColor: this.chartType === 'bar' ? '#2563eb' : colors,
                        borderWidth: 2,
                        borderRadius: this.chartType === 'bar' ? 8 : 0,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            display: this.chartType === 'doughnut',
                            position: 'bottom',
                            labels: {
                                color: isDark ? '#e5e7eb' : '#374151',
                                usePointStyle: true,
                                padding: 20
                            }
                        },
                        tooltip: { 
                            enabled: true,
                            backgroundColor: isDark ? '#374151' : '#ffffff',
                            titleColor: isDark ? '#ffffff' : '#000000',
                            bodyColor: isDark ? '#e5e7eb' : '#374151',
                            borderColor: isDark ? '#6b7280' : '#e5e7eb',
                            borderWidth: 1
                        }
                    },
                    scales: this.chartType === 'bar' ? {
                        y: { 
                            beginAtZero: true,
                            grid: {
                                color: isDark ? '#374151' : '#f3f4f6'
                            },
                            ticks: {
                                color: isDark ? '#e5e7eb' : '#374151'
                            }
                        },
                        x: {
                            grid: {
                                color: isDark ? '#374151' : '#f3f4f6'
                            },
                            ticks: {
                                color: isDark ? '#e5e7eb' : '#374151'
                            }
                        }
                    } : {}
                }
            });
        },
        
        init() {
            this.initChart();
            
            // Auto refresh data every 30 seconds
            setInterval(() => {
                // Here you would refresh dashboard data
                console.log('Refreshing dashboard data...');
            }, 30000);
        }
    }
}
</script>
</x-admin-layout>