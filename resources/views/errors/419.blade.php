<x-guest-layout>
    <div class="max-w-xl mx-auto py-12 text-center">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-red-600 mb-4">419</h1>
            <p class="text-xl text-gray-700 mb-6">Ups! Session kamu telah habis.
                {{ $exception->getMessage() ?: 'Silahkan scan ulang meja Anda.' }}
            </p>
            <a href="{{ route('guest.reservation') }}"
               class="inline-block px-6 py-3 bg-yellow-600 hover:bg-yellow-700 text-white font-semibold rounded">
               Ke Halaman Reservasi
            </a>
        </div>
    </div>
</x-guest-layout>
