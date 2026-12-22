<x-apps-layout>
    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
    <div class="min-h-screen bg-gradient-to-br from-orange-50 to-amber-50 dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto px-4 py-8">
            <!-- Header Section -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 dark:bg-orange-900 rounded-full mb-4">
                    <i class="fas fa-coffee text-2xl text-orange-600 dark:text-orange-400"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-800 dark:text-white mb-2">Menu Kopi</h1>
                <p class="text-gray-600 dark:text-gray-300">Nikmati berbagai pilihan kopi dan minuman terbaik kami</p>
            </div>

            <!-- Filter & Search Section -->
            <div x-data="menuFilter(@json($menus), @json($categories), '{{ request('category') }}', '{{ request('search') }}')" x-init="init()" class="relative w-full max-w-4xl mx-auto mb-8">

                <!-- Filter Form -->
                <form id="product-filter" method="GET" action="{{ route('user.products.index') }}" class="flex flex-col md:flex-row gap-3 mb-6 items-stretch md:items-center">
                    <!-- Search Input -->
                    <div class="flex-1 relative">
                        <input type="text" 
                            name="search"
                            x-model="searchTerm"
                            placeholder="Cari menu..."
                            class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent dark:bg-gray-700 dark:text-white dark:border-gray-600 transition-all duration-200"
                        >
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </span>
                    </div>

                    <!-- Category Select -->
                    <div class="relative w-full md:w-48">
                        <select name="category" x-model="selectedCategory" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent dark:bg-gray-700 dark:text-white dark:border-gray-600 transition-all duration-200">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->uuid }}" 
                                    {{ (request('category') == $cat->uuid || old('category') == $cat->uuid) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </span>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg shadow transition-all duration-200">
                        Cari
                    </button>
                </form>

                <!-- Filtered Menus -->
                <template x-if="filteredMenus.length === 0">
                    <div class="text-center py-16 text-gray-600">Menu tidak ditemukan</div>
                </template>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <template x-for="menu in filteredMenus" :key="menu.id">
                        <div class="bg-white p-4 rounded-lg shadow">
                            <h3 class="font-semibold" x-text="menu.name"></h3>
                            <p class="text-gray-500 text-sm" x-text="menu.description"></p>
                            <p class="mt-2 font-bold" x-text="'Rp ' + menu.price.toLocaleString()"></p>
                        </div>
                    </template>
                </div>
            </div>


            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($menus as $menu)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden group flex flex-col h-full"
                         x-data="productCard({{ $menu->id }})">
                        
                        <!-- Product Image -->
                        <div class="relative overflow-hidden">
                            @if ($menu->image)
                                <img 
                                    src="{{ Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                >
                            @else
                                <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-700">
                                    <div class="text-center">
                                        <i class="fas fa-image text-4xl text-gray-400 mb-2"></i>
                                        <p class="text-sm text-gray-500">Tidak ada gambar</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Category Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-white/90 dark:bg-gray-800/90 text-gray-800 dark:text-white px-3 py-1 rounded-full text-xs font-medium backdrop-blur-sm">
                                    {{ $menu->category->name ?? 'Tanpa Kategori' }}
                                </span>
                            </div>
                        </div>

                        <!-- Product Content -->
                        <div class="p-6 flex flex-col flex-grow">
                            <!-- Title & Price -->
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-2 line-clamp-1">{{ $menu->name }}</h3>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-2xl font-bold text-orange-600 dark:text-orange-400">
                                        Rp{{ number_format($menu->price, 0, ',', '.') }}
                                    </span>
                                    <div class="flex items-center text-yellow-400">
                                        <i class="fas fa-star text-sm"></i>
                                        <span class="text-sm text-gray-600 dark:text-gray-300 ml-1">4.8</span>
                                    </div>
                                </div>
                                <div class="min-h-[48px]">
                                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed line-clamp-2">
                                        {{ $menu->description ?: 'Tidak ada deskripsi untuk menu ini.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Options -->
                            <div class="mb-4 flex-grow">
                                <h4 class="text-sm font-semibold text-gray-800 dark:text-white mb-2 flex items-center">
                                    <i class="fas fa-cogs mr-2 text-orange-500"></i>
                                    Pilih Opsi:
                                </h4>
                                @if($menu->options->count())
                                    <div class="flex flex-wrap gap-2 max-h-20 overflow-y-auto">
                                        @foreach($menu->options as $option)
                                            <button 
                                                type="button"
                                                @click="setOption('{{ $option->name }}', {{ $option->extra_price }})"
                                                class="px-3 py-1 rounded-full text-xs font-medium border transition-all duration-200"
                                                :class="selectedOption === '{{ $option->name }}' 
                                                    ? 'bg-orange-500 text-white border-orange-500 shadow-md' 
                                                    : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-orange-100 dark:hover:bg-gray-600'"
                                            >
                                                {{ $option->name }} 
                                                @if($option->extra_price > 0)
                                                    | +Rp{{ number_format($option->extra_price, 0, ',', '.') }}
                                                @endif
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="px-3 py-2 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium border border-gray-300 dark:border-gray-600 inline-block">
                                        Tidak ada opsi tambahan
                                    </div>
                                @endif
                            </div>

                            <!-- Quantity & Add to Cart -->
                            <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-600 mt-auto">
                                <!-- Quantity Controls -->
                                <div class="flex items-center space-x-3">
                                    <button @click="decrease"
                                            class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-orange-100 dark:hover:bg-gray-600 text-gray-800 dark:text-white transition-all duration-200 flex items-center justify-center">
                                        <i class="fas fa-minus text-xs"></i>
                                    </button>

                                    <span class="w-8 text-center text-lg font-semibold text-gray-900 dark:text-white" x-text="qty"></span>

                                    <button @click="increase"
                                            class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-700 hover:bg-orange-100 dark:hover:bg-gray-600 text-gray-800 dark:text-white transition-all duration-200 flex items-center justify-center">
                                        <i class="fas fa-plus text-xs"></i>
                                    </button>
                                </div>

                                <!-- Add to Cart Button -->
                                @if($tableCode)
                                    <button @click="addToCart"
                                            class="bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-medium px-4 py-2 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 flex items-center">
                                        <i class="fas fa-cart-plus mr-2"></i>
                                        Tambah
                                    </button>
                                @else
                                    <button onclick="window.location.href='{{ route('guest.reservation') }}'"
                                            class="bg-gradient-to-r from-blue-500 to-purple-500 hover:from-blue-600 hover:to-purple-600 text-white font-medium px-4 py-2 rounded-lg shadow-md hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200 flex items-center">
                                        <i class="fas fa-utensils mr-2"></i>
                                        Reservasi
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State -->
            @if($menus->isEmpty())
                <div class="text-center py-16">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-full mb-4">
                        <i class="fas fa-search text-3xl text-gray-400"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">Menu tidak ditemukan</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">Coba ubah kata kunci pencarian atau filter kategori</p>
                    <a href="{{ route('user.products.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg transition-colors duration-200">
                        <i class="fas fa-refresh mr-2"></i>
                        Reset Filter
                    </a>
                </div>
            @endif
            <!-- Pagination -->
            @if($menus->isNotEmpty())
                <div class="mt-6">
                    {{ $menus->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </div>
        </div>
    </div>

<script>window.hasTableCode = {{ session()->has('current_table_code') ? 'true' : 'false' }};</script>
<script>document.getElementById('product-filter').addEventListener('submit', function(e){
    Array.from(this.elements).forEach(el => {
        if(el.name && !el.value.trim()) el.disabled = true;
    });
});
</script>
</x-apps-layout>
