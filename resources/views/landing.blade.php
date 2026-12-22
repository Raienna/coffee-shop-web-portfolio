<x-apps-layout>

<!-- Hero Section -->
<section class="relative min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-red-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5 dark:opacity-10">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: url(&quot;data:image/svg+xml,<svg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'><g fill='none' fill-rule='evenodd'><g fill='%23000000' fill-opacity='1'><circle cx='30' cy='30' r='2'/></g></g></svg>&quot;); background-size: 60px 60px;"></div>
    </div>


    <div class="relative z-10 container mx-auto px-6 py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center min-h-screen">
            <!-- Left Content -->
            <div class="space-y-8">
                <!-- Badge -->
                <div class="inline-flex items-center px-4 py-2 bg-amber-100 dark:bg-amber-900/30 text-amber-800 dark:text-amber-200 rounded-full text-sm font-medium">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Kopi Premium Terbaik No: 1 di CoffeeShop Sendiri
                </div>

                <!-- Main Heading -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4 lg:gap-8">
                        <h1 class="text-5xl lg:text-7xl font-bold text-gray-900 dark:text-white leading-tight">
                            <span class="text-amber-600 dark:text-amber-400">Caffe</span>
                            <br>
                            <span class="text-orange-600 dark:text-orange-400">Shop</span>
                        </h1>
                        <div class="hidden sm:block">
                            <x-application-logo class="w-20 h-20 lg:w-28 lg:h-28 text-amber-600 dark:text-amber-400 opacity-80 hover:opacity-100 transition-opacity duration-300" />
                        </div>
                    </div>
                    <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed max-w-lg">
                        Nikmati pengalaman kopi yang tak terlupakan di tengah suasana sawah hijau yang menenangkan. 
                        Setiap tegukan adalah perjalanan rasa yang sempurna.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('user.products.index') }}" 
                       class="group inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-amber-600 to-orange-600 dark:from-amber-500 dark:to-orange-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Lihat Menu
                    </a>
                    <button onclick="scrollToSection('tentang-kami')" class="group inline-flex items-center justify-center px-8 py-4 border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 font-semibold rounded-xl hover:border-amber-500 dark:hover:border-amber-400 hover:text-amber-600 dark:hover:text-amber-400 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Tentang Kami
                    </button>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-amber-600 dark:text-amber-400 mb-1">150+</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Menu Minuman</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-orange-600 dark:text-orange-400 mb-1">5000+</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Pelanggan Puas</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-red-600 dark:text-red-400 mb-1">4.9</div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">Rating Bintang</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Hero Image -->
            <div class="relative">
                <div class="relative z-10">
                    <img src="{{ asset('storage/images/leanding.png') }}" 
                         alt="Coffee Shop" 
                         class="w-full h-auto rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500">
                </div>
                <!-- Decorative Elements -->
                <div class="absolute -top-4 -right-4 w-20 h-20 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full opacity-20 animate-pulse"></div>
                <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-gradient-to-br from-red-400 to-pink-500 rounded-full opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<!-- Features Section -->
<section id="mengapa-kami" class="py-20 bg-white dark:bg-gray-900">
    <div class="container mx-auto px-6">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Mengapa Memilih <span class="text-amber-600 dark:text-amber-400">Kami?</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Kami berkomitmen memberikan pengalaman terbaik dengan kualitas premium dan pelayanan yang ramah
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group p-8 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-2xl border border-amber-100 dark:border-amber-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-500 dark:from-amber-400 dark:to-orange-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Kopi Premium</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Biji kopi pilihan terbaik dari petani lokal dengan proses roasting yang sempurna untuk cita rasa yang tak terlupakan.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="group p-8 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-2xl border border-green-100 dark:border-green-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-500 dark:from-green-400 dark:to-emerald-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Suasana Asri</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Nikmati kopi di tengah pemandangan sawah hijau yang menenangkan, tempat ideal untuk relaksasi dan refreshing.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="group p-8 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-2xl border border-blue-100 dark:border-blue-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-500 dark:from-blue-400 dark:to-indigo-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Pelayanan Ramah</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Tim barista berpengalaman siap melayani dengan senyuman dan menghadirkan pengalaman berkesan untuk setiap tamu.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="group p-8 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-2xl border border-purple-100 dark:border-purple-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 dark:from-purple-400 dark:to-pink-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Buka 24 Jam</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Kami melayani kapan saja Anda membutuhkan secangkir kopi hangat, dari pagi hingga larut malam.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="group p-8 bg-gradient-to-br from-yellow-50 to-amber-50 dark:from-yellow-900/20 dark:to-amber-900/20 rounded-2xl border border-yellow-100 dark:border-yellow-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-amber-500 dark:from-yellow-400 dark:to-amber-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Harga Terjangkau</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Nikmati kopi berkualitas premium dengan harga yang bersahabat di kantong, cocok untuk semua kalangan.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="group p-8 bg-gradient-to-br from-rose-50 to-red-50 dark:from-rose-900/20 dark:to-red-900/20 rounded-2xl border border-rose-100 dark:border-rose-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-br from-rose-500 to-red-500 dark:from-rose-400 dark:to-red-400 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">WiFi Gratis</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Koneksi internet super cepat untuk mendukung aktivitas kerja atau bersantai sambil menikmati kopi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="tentang-kami" class="py-20 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Left Content -->
            <div class="space-y-8">
                <div class="space-y-6">
                    <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white">
                        🌾 Tentang <span class="text-amber-600 dark:text-amber-400">Kami</span>
                    </h2>
                    <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed">
                        Warung Kopi Pesawahan lahir dari semangat menyajikan kenikmatan kopi lokal dalam suasana pedesaan yang autentik dan menenangkan.
                    </p>
                    <p class="text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                        Kami percaya bahwa kopi terbaik dinikmati dalam ketenangan, dengan udara segar sawah, dan suara alam sebagai musik latar yang sempurna. Setiap cangkir kopi kami adalah cerminan dari dedikasi terhadap kualitas dan cinta pada tradisi.
                    </p>
                </div>

                <!-- Achievement Stats -->
                <div class="grid grid-cols-2 gap-6">
                    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-amber-100 dark:border-amber-800/30">
                        <div class="text-3xl font-bold text-amber-600 dark:text-amber-400 mb-2">10+</div>
                        <div class="text-gray-600 dark:text-gray-300">Tahun Pengalaman</div>
                    </div>
                    <div class="p-6 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-orange-100 dark:border-orange-800/30">
                        <div class="text-3xl font-bold text-orange-600 dark:text-orange-400 mb-2">100%</div>
                        <div class="text-gray-600 dark:text-gray-300">Kopi Lokal</div>
                    </div>
                </div>

                <!-- CTA -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button onclick="scrollToSection('tim-kami')" class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-amber-600 to-orange-600 dark:from-amber-500 dark:to-orange-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Hubungi Kami
                    </button>
                    <button onclick="scrollToSection('lokasi-kami')" class="inline-flex items-center justify-center px-8 py-4 border-2 border-amber-500 dark:border-amber-400 text-amber-600 dark:text-amber-400 font-semibold rounded-xl hover:bg-amber-50 dark:hover:bg-amber-900/20 transition-all duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Lokasi Kami
                    </button>
                </div>
            </div>

            <!-- Right Content - Image -->
            <div class="relative">
                <div class="relative z-10">
                    <img src="{{ asset('storage/images/leanding.png') }}" 
                         alt="Suasana Coffee Shop" 
                         class="w-full h-auto rounded-2xl shadow-2xl border-4 border-white">
                </div>
                <!-- Decorative Elements -->
                <div class="absolute -top-6 -right-6 w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full opacity-20 animate-pulse"></div>
                <div class="absolute -bottom-8 -left-8 w-20 h-20 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
            </div>
        </div>
    </div>
</section>

<!-- Tim Kami Section -->
<section id="tim-kami" class="py-20 bg-white dark:bg-gray-900">
    <div class="container mx-auto px-6">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Tim <span class="text-amber-600 dark:text-amber-400">Kami</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Orang-orang berdedikasi di balik kesuksesan Coffee Shop kami
            </p>
        </div>

        <!-- Team Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <!-- Pemilik -->
            <div class="group bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 rounded-2xl p-8 border border-amber-100 dark:border-amber-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-amber-400 to-orange-500 p-1 group-hover:scale-110 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-amber-500 to-orange-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $footerData['Founder_Pemilik'] ?? 'anonym' }}</h3>
                    <p class="text-amber-600 dark:text-amber-400 font-semibold mb-3">Founder & Pemilik</p>
                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                        Memiliki passion dalam dunia kopi selama 10+ tahun. Visinya adalah menghadirkan kopi berkualitas tinggi dengan suasana yang nyaman.
                    </p>
                </div>
            </div>

            <!-- Mitra Bisnis 1 -->
            <div class="group bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-2xl p-8 border border-green-100 dark:border-green-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-green-400 to-emerald-500 p-1 group-hover:scale-110 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $footerData['Co_founder'] ?? 'anonym' }}</h3>
                    <p class="text-green-600 dark:text-green-400 font-semibold mb-3">Co-Founder & Partner</p>
                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                        Ahli dalam bidang kuliner dan manajemen operasional. Bertanggung jawab atas inovasi menu dan kualitas pelayanan.
                    </p>
                </div>
            </div>

            <!-- Head Barista -->
            <div class="group bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-2xl p-8 border border-blue-100 dark:border-blue-800/30 hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                <div class="text-center">
                    <div class="relative mb-6">
                        <div class="w-24 h-24 mx-auto rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 p-1 group-hover:scale-110 transition-transform duration-300">
                            <div class="w-full h-full rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $footerData['Barista'] ?? 'anonym' }}</h3>
                    <p class="text-blue-600 dark:text-blue-400 font-semibold mb-3">Head Barista</p>
                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed">
                        Barista bersertifikat internasional dengan pengalaman 8+ tahun. Ahli dalam latte art dan brewing techniques.
                    </p>
                </div>
            </div>
        </div>

        <!-- Achievement Banner -->

        <!-- CTA to Menu -->
        <div class="text-center mt-12">
            <a href="{{ route('user.products.index') }}" 
               class="inline-flex items-center justify-center px-10 py-4 bg-gradient-to-r from-amber-600 to-orange-600 dark:from-amber-500 dark:to-orange-500 text-white font-bold text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Lihat Menu Kami
            </a>
        </div>
    </div>
</section>


<!-- Contact/Location Section -->

<!-- JavaScript for Smooth Scrolling -->
<script>
function scrollToSection(sectionId) {
    const element = document.getElementById(sectionId);
    if (element) {
        element.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }
}

// Optional: Add active navigation highlight
document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for navigation highlights
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('[onclick*="scrollToSection"]');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Remove active class from all nav links
                navLinks.forEach(link => {
                    link.classList.remove('bg-amber-100', 'text-amber-800');
                });
                
                // Add active class to current section's nav link
                const targetId = entry.target.id;
                navLinks.forEach(link => {
                    if (link.getAttribute('onclick').includes(targetId)) {
                        link.classList.add('bg-amber-100', 'text-amber-800');
                    }
                });
            }
        });
    }, {
        threshold: 0.3,
        rootMargin: '-50px 0px -50px 0px'
    });
    
    sections.forEach(section => {
        observer.observe(section);
    });
});
</script>
</x-apps-layout>
