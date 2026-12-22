<x-guest-layout>
<div class="max-w-xl mx-auto py-12 text-center">
    <div class="text-center">
        <h1 class="text-6xl font-bold text-gray-700">404</h1>
        <p class="mt-4 text-xl">
            {{ $exception->getMessage() ?: 'Halaman yang kamu cari tidak ditemukan.' }}
        </p>
        <a href="{{ url('/') }}"
           class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Kembali ke Beranda
        </a>
    </div>
</div>
</x-guest-layout>
