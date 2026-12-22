<footer id="lokasi-kami" class="bg-gradient-to-br from-gray-900 to-gray-800 dark:from-gray-950 dark:to-gray-900 text-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 py-12">
            <!-- Contact Info -->
            <div class="space-y-6">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl flex items-center justify-center shadow-lg">
                        <x-application-logo class="w-6 h-6 text-white" />
                    </div>
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-orange-400 to-amber-400 bg-clip-text text-transparent">
                        Coffee Shop
                    </h2>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold mb-3 flex items-center">
                            <i class="fas fa-clock mr-3 text-orange-400"></i>
                            Jam Operasional
                        </h3>
                        <div class="pl-6 space-y-1 text-gray-300">
                            <p>{{ $footerData['operating_hours_weekday'] ?? 'Senin - Jumat: 08.00 - 22.00' }}</p>
                            <p>{{ $footerData['operating_hours_weekend'] ?? 'Sabtu - Minggu: 09.00 - 23.00' }}</p>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-3 flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-orange-400"></i>
                            Alamat
                        </h3>
                        <p class="pl-6 text-gray-300">{{ $footerData['address'] ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <h3 class="text-lg font-semibold mb-3 flex items-center">
                            <i class="fas fa-phone mr-3 text-orange-400"></i>
                            Kontak
                        </h3>
                        <div class="pl-6 space-y-1 text-gray-300">
                            <p>Telepon: {{ $footerData['phone'] ?? '-' }}</p>
                            <p>WhatsApp: {{ $footerData['whatsapp'] ?? '-' }}</p>
                            @if(isset($footerData['email']))
                                <p>Email: {{ $footerData['email'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Map -->
            <div class="space-y-4">
                <h3 class="text-lg font-semibold flex items-center">
                    <i class="fas fa-map mr-3 text-orange-400"></i>
                    Lokasi Kami
                </h3>
                <div class="rounded-xl overflow-hidden shadow-xl">
                    <iframe 
                        class="w-full h-64 lg:h-80" 
                        src="{{ $footerData['map_embed_url'] ?? '-' }}" 
                        allowfullscreen="" 
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-t border-gray-700 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div class="flex flex-wrap justify-center md:justify-start items-center space-x-6 text-sm text-gray-400">
                    <a href="{{ route('faqs.public') }}" class="hover:text-orange-400 transition-colors duration-200 flex items-center">
                        <i class="fas fa-question-circle mr-2"></i>FAQ
                    </a>
                    <a href="#" class="hover:text-orange-400 transition-colors duration-200 flex items-center">
                        <i class="fas fa-star mr-2"></i>Ulasan
                    </a>
                    <a href="#" class="hover:text-orange-400 transition-colors duration-200 flex items-center">
                        <i class="fas fa-history mr-2"></i>Riwayat Pesanan
                    </a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <p class="text-sm text-gray-400">
                        &copy; {{ date('Y') }} {{ $footerData['company_name'] ?? 'Coffee Shop' }}. All rights reserved.
                    </p>
                    <div class="flex space-x-3">
                        @if(isset($footerData['facebook_url']) && $footerData['facebook_url'])
                            <a href="{{ $footerData['facebook_url'] }}" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors duration-200">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if(isset($footerData['instagram_url']) && $footerData['instagram_url'])
                            <a href="{{ $footerData['instagram_url'] }}" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors duration-200">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if(isset($footerData['whatsapp_url']) && $footerData['whatsapp_url'])
                            <a href="{{ $footerData['whatsapp_url'] }}" target="_blank" class="text-gray-400 hover:text-orange-400 transition-colors duration-200">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                        @if(!isset($footerData['facebook_url']) && !isset($footerData['instagram_url']) && !isset($footerData['whatsapp_url']))
                            <!-- Default social media links if none are set -->
                            <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-200">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-200">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-orange-400 transition-colors duration-200">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>