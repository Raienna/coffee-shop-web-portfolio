@props(['id', 'title' => 'Konfirmasi Hapus', 'message' => 'Apakah Anda yakin ingin menghapus item ini?', 'itemName' => ''])

<!-- Delete Confirmation Modal -->
<div id="{{ $id }}" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-xl bg-white dark:bg-gray-800 dark:border-gray-700">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ $title }}</h3>
            </div>
            <button onclick="closeDeleteModal('{{ $id }}')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="py-4">
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                            Peringatan Penghapusan
                        </h3>
                        <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                            <p>{{ $message }}</p>
                            @if($itemName)
                                <div class="mt-2 p-2 bg-white dark:bg-gray-700 rounded border border-red-200 dark:border-red-600">
                                    <p class="font-medium text-gray-900 dark:text-white">Item yang akan dihapus:</p>
                                    <p class="text-red-600 dark:text-red-400 font-semibold">{{ $itemName }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Tindakan ini tidak dapat dibatalkan. Data yang dihapus akan hilang secara permanen.
            </p>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-600">
            <button onclick="closeDeleteModal('{{ $id }}')" 
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:focus:ring-gray-600">
                Batal
            </button>
            <button onclick="confirmDelete('{{ $id }}')" 
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
function openDeleteModal(modalId, itemName = '') {
    const modal = document.getElementById(modalId);
    const itemNameElement = modal.querySelector('[data-item-name]');
    
    if (itemNameElement && itemName) {
        itemNameElement.textContent = itemName;
    }
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Focus trap
    modal.focus();
}

function closeDeleteModal(modalId) {
    const modal = document.getElementById(modalId);
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function confirmDelete(modalId) {
    const modal = document.getElementById(modalId);
    const form = modal.getAttribute('data-form-id');
    if (form) {
        document.getElementById(form).submit();
    }
    closeDeleteModal(modalId);
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('bg-gray-600') && event.target.classList.contains('bg-opacity-50')) {
        const modals = document.querySelectorAll('[id^="deleteModal"]');
        modals.forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                closeDeleteModal(modal.id);
            }
        });
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('[id^="deleteModal"]');
        modals.forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                closeDeleteModal(modal.id);
            }
        });
    }
});
</script>
