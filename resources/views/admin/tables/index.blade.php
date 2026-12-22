<x-admin-layout>
<div class="p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Daftar Meja</h1>
        <a href="{{ route('admin.tables.create') }}" class="inline-block bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white text-sm font-semibold px-5 py-2 rounded-lg shadow transition duration-300">
            + Tambah Meja
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-100 dark:bg-green-900 border border-green-300 dark:border-green-700 text-green-800 dark:text-green-200 px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-6 sm:grid-cols-3">
        @foreach($tables as $table)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow dark:shadow-lg p-5 flex flex-col justify-between transition-colors duration-300">
                <div class="flex flex-col gap-1 mb-4">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $table->name }}</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Kode: <span class="font-mono font-medium text-gray-900 dark:text-gray-100">{{ $table->code }}</span></p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status: <span class="capitalize">{{ $table->status }}</span></p>
                </div>

                <div class="flex flex-wrap gap-4 mb-4">
                    <div class="flex-1 min-w-[120px]">
                        <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">QR ke Halaman Order</label>
                        <div class="bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-md p-2 text-center transition-colors duration-300">
                            {!! DNS2D::getBarcodeHTML(url('/t/' . $table->code), 'QRCODE') !!}
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 mt-auto">
                    <a href="{{ route('admin.tables.edit', $table) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 dark:bg-yellow-600 dark:hover:bg-yellow-700 text-white text-sm px-4 py-2 rounded-lg transition duration-300">
                        ✏️ Edit
                    </a>
                    <form id="deleteForm{{ $table->id }}" action="{{ route('admin.tables.destroy', $table) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                    <button type="button"
                            onclick="openDeleteModal('deleteModal{{ $table->id }}', '{{ $table->name }}')"
                            class="bg-red-600 hover:bg-red-700 dark:bg-red-700 dark:hover:bg-red-800 text-white text-sm px-4 py-2 rounded-lg transition duration-300">
                        🗑️ Hapus
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal instances for each table -->
    @foreach($tables as $table)
        <x-delete-confirmation-modal 
            id="deleteModal{{ $table->id }}" 
            title="Hapus Meja {{ $table->name }}"
            message="Menghapus meja ini juga akan menghapus QR code yang terkait. Customer tidak akan bisa mengakses menu melalui QR code meja ini lagi."
            :item-name="$table->name"
            data-form-id="deleteForm{{ $table->id }}" />
    @endforeach

    <!-- Enhanced JavaScript for Modal Integration -->
    <script>
        function confirmDelete(modalId) {
            const modal = document.getElementById(modalId);
            const formId = modalId.replace('deleteModal', 'deleteForm');
            
            const form = document.getElementById(formId);
            if (form) {
                form.submit();
            }
            closeDeleteModal(modalId);
        }
    </script>
</div>
</x-admin-layout>
