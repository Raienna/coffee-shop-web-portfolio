
{{-- Hero Section --}}
<section class="relative h-screen bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('storage/images/leanding.png') }}');">
    <!-- Overlay gelap agar teks kebaca -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/70 to-black/40"></div>

    <!-- Konten -->
    <div class="relative z-10 flex items-center justify-center h-full">
        <div class="text-center px-6 max-w-4xl">
            <h1 class="text-3xl md:text-2xl font-extrabold text-white drop-shadow-lg mb-6">
                ☕ Caffe Shop
            </h1>
            <p class="text-1xl md:text-1xl text-gray-200 leading-relaxed mb-8">
                Seruput kopi hangat ditemani pemandangan sawah hijau yang membentang.  
                Tempat ideal untuk melepas penat dan menikmati kesederhanaan yang elegan.
            </p>
          <a href="{{ route('user.products.index') }}"
          class="border border-white/50 hover:border-white px-6 py-3 rounded-lg text-white font-bold transition">
          Lihat Menu
          </a>

        </div>
    </div>
</section>