<x-admin-layout>
    <div class="max-w-4xl mx-auto px-4 py-6">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow dark:shadow-lg p-6 transition-colors duration-300">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">
                {{ isset($menu) ? '✏️ Edit Menu' : '➕ Tambah Menu' }}
            </h2>

        <form
            action="{{ isset($menu) ? route('admin.products.update', $menu) : route('admin.products.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
        >
            @csrf
            @if(isset($menu))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Kolom Gambar --}}
                <div class="space-y-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Gambar Produk</label>
                    <label class="relative w-full h-48 flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-300">
                        @if(isset($menu) && $menu->image)
                            <img 
                                src="{{ Str::startsWith($menu->image, 'http') ? $menu->image : asset('storage/' . $menu->image) }}"
                                alt="{{ $menu->name }}"
                                class="absolute inset-0 w-full h-full object-cover rounded-lg"
                            >
                            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300 rounded-lg">
                                <span class="text-white text-sm font-medium">Klik untuk mengubah</span>
                            </div>
                        @else
                            <div class="text-gray-400 dark:text-gray-500 text-center flex flex-col items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm font-medium">Pilih Gambar</span>
                                <span class="text-xs mt-1">PNG, JPG hingga 2MB</span>
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/*" class="absolute inset-0 opacity-0 w-full h-full cursor-pointer" />
                    </label>
                    @error('image')
                        <p class="text-red-600 dark:text-red-400 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kolom Detail --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Menu</label>
                        <input type="text" name="name" value="{{ old('name', $menu->name ?? '') }}" placeholder="Contoh: Kopi Arabica"
                               class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300" required>
                        @error('name')
                            <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                        <textarea name="description" placeholder="Deskripsi singkat tentang menu..."
                                  class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300" rows="3">{{ old('description', $menu->description ?? '') }}</textarea>
                        @error('description')
                            <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
                        <select name="category_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $menu->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $menu->price ?? '') }}" placeholder="15000"
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300" required>
                            @error('price')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                            <select name="available" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300">
                                <option value="1" {{ old('available', $menu->available ?? 1) == 1 ? 'selected' : '' }}>✅ Tersedia</option>
                                <option value="0" {{ old('available', $menu->available ?? 1) == 0 ? 'selected' : '' }}>❌ Tidak Tersedia</option>
                            </select>
                            @error('available')
                                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu Option --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <div class="flex items-center justify-between mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Opsi Menu</label>
                    <button type="button" onclick="addOptionRow()"
                            class="inline-flex items-center px-3 py-1.5 bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-800 text-white text-sm font-medium rounded-lg shadow transition duration-300">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Tambah Opsi
                    </button>
                </div>
                
                <div id="options-container" class="space-y-3">
                    @php
                        $oldOptions = old('options', isset($menu) ? $menu->options->toArray() : []);
                    @endphp

                    @if(empty($oldOptions))
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <p class="text-sm">Belum ada opsi menu. Klik "Tambah Opsi" untuk menambahkan.</p>
                        </div>
                    @endif

                    @foreach($oldOptions as $i => $opt)
                        <div class="flex gap-3 items-center bg-gray-50 dark:bg-gray-700 p-3 rounded-lg">
                            <div class="flex-1">
                                <input type="text" name="options[{{ $i }}][name]" value="{{ $opt['name'] ?? '' }}"
                                       placeholder="Contoh: Hot, Ice, Large"
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-3 py-2 text-sm transition-colors duration-300">
                            </div>
                            <div class="w-32">
                                <input type="number" name="options[{{ $i }}][extra_price]" value="{{ $opt['extra_price'] ?? 0 }}"
                                       placeholder="0"
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-3 py-2 text-sm transition-colors duration-300">
                            </div>
                            <button type="button" onclick="removeOptionRow(this)" 
                                    class="p-2 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900 rounded-lg transition duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    @endforeach
                </div>
                
                @if(!empty($oldOptions))
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                        <span class="font-medium">Tips:</span> Kosongkan harga tambahan jika opsi tidak menambah biaya
                    </div>
                @endif
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.products.index') }}"
                   class="inline-flex items-center px-6 py-2.5 bg-gray-500 dark:bg-gray-600 hover:bg-gray-600 dark:hover:bg-gray-700 text-white text-sm font-medium rounded-lg shadow transition duration-300">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center px-6 py-2.5 bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-800 text-white text-sm font-medium rounded-lg shadow transition duration-300">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ isset($menu) ? 'Perbarui Menu' : 'Simpan Menu' }}
                </button>
            </div>
        </form>

        {{-- Script Tambah Option --}}
        <script>
            let optionIndex = {{ count($oldOptions) }};
            
            function addOptionRow() {
                const container = document.getElementById('options-container');
                
                // Remove empty state if exists
                const emptyState = container.querySelector('.text-center');
                if (emptyState) {
                    emptyState.remove();
                }
                
                const row = document.createElement('div');
                row.className = 'flex gap-3 items-center bg-gray-50 dark:bg-gray-700 p-3 rounded-lg';
                row.innerHTML = `
                    <div class="flex-1">
                        <input type="text" name="options[${optionIndex}][name]" placeholder="Contoh: Hot, Ice, Large"
                            class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-3 py-2 text-sm transition-colors duration-300">
                    </div>
                    <div class="w-32">
                        <input type="number" name="options[${optionIndex}][extra_price]" placeholder="0"
                            class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-3 py-2 text-sm transition-colors duration-300">
                    </div>
                    <button type="button" onclick="removeOptionRow(this)" 
                            class="p-2 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900 rounded-lg transition duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                `;
                container.appendChild(row);
                optionIndex++;
                
                // Show tips if this is the first option
                showTipsIfNeeded();
            }
            
            function removeOptionRow(button) {
                const container = document.getElementById('options-container');
                button.closest('.flex').remove();
                
                // Show empty state if no options left
                if (container.children.length === 0) {
                    container.innerHTML = `
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <p class="text-sm">Belum ada opsi menu. Klik "Tambah Opsi" untuk menambahkan.</p>
                        </div>
                    `;
                }
                
                showTipsIfNeeded();
            }
            
            function showTipsIfNeeded() {
                const container = document.getElementById('options-container');
                const hasOptions = container.querySelector('.flex.gap-3');
                const tipsElement = container.parentElement.querySelector('.text-xs');
                
                if (hasOptions && !tipsElement) {
                    const tips = document.createElement('div');
                    tips.className = 'text-xs text-gray-500 dark:text-gray-400 mt-2';
                    tips.innerHTML = '<span class="font-medium">Tips:</span> Kosongkan harga tambahan jika opsi tidak menambah biaya';
                    container.parentElement.appendChild(tips);
                } else if (!hasOptions && tipsElement) {
                    tipsElement.remove();
                }
            }
        </script>
    </div>
</div>
</x-admin-layout>
