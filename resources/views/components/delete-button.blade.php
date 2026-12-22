<form method="POST" action="{{ $action }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline">
    @csrf
    @method('DELETE')
    <button type="submit"
        class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded">
        Hapus
    </button>
</form>
