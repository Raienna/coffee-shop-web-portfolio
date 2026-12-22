<x-apps-layout>
    <div class="min-h-screen bg-gradient-to-br from-orange-50 to-amber-50 dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-orange-100 dark:bg-orange-900 rounded-full mb-4">
                    <i class="fas fa-shopping-cart text-2xl text-orange-600 dark:text-orange-400"></i>
                </div>
                <h1 class="text-4xl font-bold text-gray-800 dark:text-white mb-2">Keranjang Belanja</h1>
                <p class="text-gray-600 dark:text-gray-300">Selesaikan pesanan Anda</p>
            </div>

            <!-- Main Card -->
            <div class="max-w-4xl mx-auto">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-500 to-amber-500 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center">
                            <i class="fas fa-clipboard-list mr-3"></i>
                            Detail Pesanan
                        </h2>
                    </div>
                    
                    <div class="p-8" x-data="cartForm()" x-init="loadCart()">
                        <!-- Customer Info -->
                        <div class="grid md:grid-cols-2 gap-6 mb-8">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center">
                                    <i class="fas fa-user mr-2 text-orange-500"></i>
                                    Nama Customer
                                </label>
                                <input type="text" 
                                       x-model="customer_name" 
                                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200" 
                                       placeholder="Masukkan nama Anda">
                            </div>
                            
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 flex items-center">
                                    <i class="fas fa-sticky-note mr-2 text-orange-500"></i>
                                    Catatan Khusus
                                </label>
                                <textarea x-model="note" 
                                         rows="3"
                                         class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-all duration-200" 
                                         placeholder="Contoh: Jangan terlalu manis, ekstra es"></textarea>
                            </div>
                        </div>

                        <!-- Cart Items -->
                        <div x-data="cartForm()" x-init="loadCart()">
                            <div class="mb-8">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center">
                                    <i class="fas fa-coffee mr-2 text-orange-500"></i>
                                    Item Pesanan
                                </h3>

                                <template x-if="items.length === 0">
                                    <p class="text-gray-500 dark:text-gray-300">Keranjang kosong.</p>
                                </template>

                                <div class="space-y-3">
                                    <template x-for="item in items" :key="item.menu_id + '-' + (item.option_name || '')">
                                        <div class="flex flex-col sm:flex-row justify-between border-b py-3 text-sm sm:items-center">
                                            <!-- Kiri: Informasi menu -->
                                            <div class="space-y-1 sm:flex-1">
                                                <p class="font-semibold text-gray-900 dark:text-white" x-text="item.name"></p>

                                                <template x-if="item.option_name">
                                                    <p class="text-xs text-gray-500" x-text="'Varian: ' + item.option_name"></p>
                                                </template>

                                                <p class="text-xs text-gray-500" x-text="'Harga Satuan: Rp' + (item.price).toLocaleString('id-ID')"></p>

                                                <template x-if="item.extra_price && item.extra_price > 0">
                                                    <p class="text-xs text-gray-500" x-text="'Tambah Opsi: Rp' + (item.extra_price).toLocaleString('id-ID')"></p>
                                                </template>

                                                <!-- Kontrol Qty -->
                                                <div class="flex items-center space-x-2 mt-1">
                                                    <button
                                                        @click="updateQty(item.menu_id, item.option_name, Math.max(1, item.quantity - 1))"
                                                        class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-orange-100 text-gray-800 dark:text-white">
                                                        <i class="fas fa-minus text-xs"></i>
                                                    </button>

                                                    <span class="w-8 text-center font-semibold" x-text="item.quantity"></span>

                                                    <button
                                                        @click="updateQty(item.menu_id, item.option_name, item.quantity + 1)"
                                                        class="w-6 h-6 flex items-center justify-center rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-orange-100 text-gray-800 dark:text-white">
                                                        <i class="fas fa-plus text-xs"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Kanan: Subtotal + hapus -->
                                            <div class="text-right mt-3 sm:mt-0 sm:text-left sm:flex sm:flex-col sm:items-end">
                                                <p class="font-semibold text-gray-800 dark:text-white mb-1"
                                                x-text="'Subtotal: Rp' + item.subtotal.toLocaleString('id-ID')">
                                                </p>

                                                <button
                                                    @click="removeItem(item.menu_id, item.option_name)"
                                                    class="text-red-500 text-xs hover:underline">
                                                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="flex justify-between font-bold text-gray-900 dark:text-white border-t pt-3 mt-3" x-show="total > 0">
                                    <span>Total</span>
                                    <span x-text="'Rp' + total.toLocaleString('id-ID')"></span>
                                </div>
                            </div>
                        </div>


                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-600">
                            <button onclick="history.back()" 
                                    class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-700 dark:text-white rounded-lg font-medium transition-all duration-200 flex items-center justify-center">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Kembali
                            </button>
                            
                            <button @click="checkout"
                                    class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white rounded-lg font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
                                <i class="fas fa-credit-card mr-2"></i>
                                Checkout Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



</x-apps-layout>
