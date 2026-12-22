<x-admin-layout>
    <div class="p-6">
        <!-- Header Section -->
        <div class="mb-6">
            <div class="flex items-center space-x-3 mb-4">
                <a href="{{ route('admin.faqs.index') }}" 
                   class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-600 dark:text-gray-400 transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Edit FAQ</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Perbarui informasi FAQ</p>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow border border-gray-200 dark:border-gray-700">
            <div class="p-6">
                <form action="{{ route('admin.faqs.update', $faQ->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Category Field -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category" id="category" 
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 @error('category') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                            <option value="">Pilih kategori...</option>
                            <option value="umum" {{ (old('category', $faQ->category) == 'umum') ? 'selected' : '' }}>Umum</option>
                            <option value="menu" {{ (old('category', $faQ->category) == 'menu') ? 'selected' : '' }}>Menu</option>
                            <option value="pemesanan" {{ (old('category', $faQ->category) == 'pemesanan') ? 'selected' : '' }}>Pemesanan</option>
                            <option value="pembayaran" {{ (old('category', $faQ->category) == 'pembayaran') ? 'selected' : '' }}>Pembayaran</option>
                            <option value="layanan" {{ (old('category', $faQ->category) == 'layanan') ? 'selected' : '' }}>Layanan</option>
                            <option value="lainnya" {{ (old('category', $faQ->category) == 'lainnya') ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Question Field -->
                    <div>
                        <label for="question" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="question" id="question" value="{{ old('question', $faQ->question) }}" 
                               placeholder="Masukkan pertanyaan yang sering ditanyakan..."
                               class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 @error('question') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">
                        @error('question')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Maksimal 255 karakter</p>
                    </div>

                    <!-- Answer Field -->
                    <div>
                        <label for="answer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Jawaban <span class="text-red-500">*</span>
                        </label>
                        <textarea name="answer" id="answer" rows="6" 
                                  placeholder="Berikan jawaban yang lengkap dan jelas..."
                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 resize-vertical @error('answer') border-red-300 focus:ring-red-500 focus:border-red-500 @enderror">{{ old('answer', $faQ->answer) }}</textarea>
                        @error('answer')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Berikan jawaban yang detail dan mudah dipahami</p>
                    </div>

                    <!-- Changes Summary -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border border-blue-200 dark:border-blue-700">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">Informasi FAQ</h3>
                                <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                                    <p>• Dibuat: {{ $faQ->created_at->format('d M Y H:i') }}</p>
                                    <p>• Terakhir diperbarui: {{ $faQ->updated_at->format('d M Y H:i') }}</p>
                                    <p>• ID: #{{ $faQ->id }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
                        <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Preview FAQ</h3>
                        <div class="space-y-3">
                            <div>
                                <span id="preview-category" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200">
                                    {{ ucfirst($faQ->category) }}
                                </span>
                            </div>
                            <div>
                                <h4 id="preview-question" class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $faQ->question }}
                                </h4>
                            </div>
                            <div class="p-3 bg-white dark:bg-gray-700 rounded-lg border-l-4 border-blue-500">
                                <p id="preview-answer" class="text-gray-600 dark:text-gray-300">
                                    {{ $faQ->answer }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <button type="submit" 
                                class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white text-sm font-medium rounded-lg shadow transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.faqs.show', $faQ->id) }}" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 dark:bg-green-700 dark:hover:bg-green-800 text-white text-sm font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Lihat FAQ
                        </a>
                        <a href="{{ route('admin.faqs.index') }}" 
                           class="inline-flex items-center justify-center px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-600 dark:hover:bg-gray-500 text-gray-800 dark:text-gray-200 text-sm font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript for Enhanced UX -->
    <script>
        // Live preview functionality
        function updatePreview() {
            const category = document.getElementById('category').value || 'Kategori';
            const question = document.getElementById('question').value || 'Pertanyaan akan muncul di sini...';
            const answer = document.getElementById('answer').value || 'Jawaban akan muncul di sini...';

            document.getElementById('preview-category').textContent = category.charAt(0).toUpperCase() + category.slice(1);
            document.getElementById('preview-question').textContent = question;
            document.getElementById('preview-answer').textContent = answer;
        }

        // Add event listeners for live preview
        document.getElementById('category').addEventListener('change', updatePreview);
        document.getElementById('question').addEventListener('input', updatePreview);
        document.getElementById('answer').addEventListener('input', updatePreview);

        // Character counter for question
        const questionInput = document.getElementById('question');
        const maxLength = 255;

        questionInput.addEventListener('input', function() {
            const remaining = maxLength - this.value.length;
            let counterElement = document.getElementById('question-counter');
            
            if (!counterElement) {
                counterElement = document.createElement('p');
                counterElement.id = 'question-counter';
                counterElement.className = 'mt-1 text-sm text-gray-500 dark:text-gray-400';
                questionInput.parentNode.appendChild(counterElement);
            }
            
            counterElement.textContent = `${this.value.length}/${maxLength} karakter`;
            
            if (remaining < 50) {
                counterElement.className = 'mt-1 text-sm text-orange-500 dark:text-orange-400';
            } else if (remaining < 20) {
                counterElement.className = 'mt-1 text-sm text-red-500 dark:text-red-400';
            } else {
                counterElement.className = 'mt-1 text-sm text-gray-500 dark:text-gray-400';
            }
        });

        // Auto-resize textarea
        const answerTextarea = document.getElementById('answer');
        answerTextarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Initial textarea resize
        answerTextarea.style.height = 'auto';
        answerTextarea.style.height = (answerTextarea.scrollHeight) + 'px';
    </script>
</x-admin-layout>
