<x-admin-layout>
<div class="max-w-3xl mx-auto px-4 py-6">
    {{-- Notifikasi --}}
    
    {{-- Judul Form --}}
    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">
        {{ isset($table) ? 'Edit Meja' : 'Tambah Meja' }}
    </h1>

    <form 
        action="{{ isset($table) ? route('admin.tables.update', $table) : route('admin.tables.store') }}" 
        method="POST" 
        class="bg-white dark:bg-gray-800 shadow-md dark:shadow-lg border border-gray-200 dark:border-gray-700 rounded-xl p-6 space-y-4 transition-colors duration-300">
        @csrf
        @if(isset($table))
            @method('PUT')
        @endif

        {{-- Nama Meja --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Meja</label>
            <input type="text" name="name" id="name"
                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300"
                   value="{{ old('name', $table->name ?? '') }}" required>
            @error('name')
                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kode Meja --}}
        <div>
            <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode Barcode</label>
            <input type="text" name="code" id="code"
                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm uppercase tracking-wider transition-colors duration-300"
                   value="{{ old('code', $table->code ?? strtoupper(\Illuminate\Support\Str::random(6))) }}" required>
            @error('code')
                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status --}}
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
            <select name="status" id="status" 
                    class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400 px-4 py-2 text-sm transition-colors duration-300"
                    required>
                @foreach(['available', 'occupied', 'maintenance'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $table->status ?? '') === $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <p class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.tables.index') }}"
               class="inline-flex items-center px-4 py-2 text-sm bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg transition duration-300">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 text-sm bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-800 text-white rounded-lg transition duration-300">
                {{ isset($table) ? 'Perbarui' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
</x-admin-layout>
