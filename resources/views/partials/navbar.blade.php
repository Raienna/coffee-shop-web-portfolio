<nav class="fixed top-0 left-0 w-full backdrop-blur-lg bg-white/95 dark:bg-gray-900/95 shadow-lg z-50 border-b border-orange-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo & Brand -->
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl flex items-center justify-center shadow-lg">
                    <x-application-logo class="w-6 h-6 text-white" />
                </div>
                <div class="text-xl font-bold bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent">
                    Coffee Shop
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('landing') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 font-medium transition-colors duration-200 flex items-center">
                    <i class="fas fa-home mr-2"></i>Home
                </a>
                <a href="{{ route('user.products.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 font-medium transition-colors duration-200 flex items-center">
                    <i class="fas fa-coffee mr-2"></i>Menu
                </a>
                
                <!-- Cart Icon with Badge -->
                <a href="{{ route('keranjang') }}" class="relative text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 transition-colors duration-200 p-2 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-800" x-init="$store.cart.load()">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    <span 
                         x-show="$store.cart.count > 0"
                         x-text="$store.cart.count"
                         class="absolute -top-1 -right-1 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold shadow-lg animate-pulse">
                    </span>
                </a>
                
                <!-- Theme Toggle -->
                <button 
                     @click="$store.theme.toggle()" 
                     class="flex items-center gap-2 px-3 py-2 text-sm bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-200 shadow-sm"
                >
                     <template x-if="$store.theme.isDark">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-sun text-yellow-500"></i>
                            <span class="hidden sm:inline">Light</span>
                        </span>
                     </template>
                     <template x-if="!$store.theme.isDark">
                        <span class="flex items-center gap-2">
                            <i class="fas fa-moon text-blue-500"></i>
                            <span class="hidden sm:inline">Dark</span>
                        </span>
                     </template>
                </button>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center space-x-4">
                <!-- Mobile Cart -->
                <a href="{{ route('keranjang') }}" class="relative text-gray-700 dark:text-gray-300 p-2" x-init="$store.cart.load()">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    <span 
                         x-show="$store.cart.count > 0"
                         x-text="$store.cart.count"
                         class="absolute -top-1 -right-1 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-bold">
                    </span>
                </a>
                
                <!-- Mobile Theme Toggle -->
                <button 
                     @click="$store.theme.toggle()" 
                     class="p-2 text-gray-700 dark:text-gray-300"
                >
                     <template x-if="$store.theme.isDark">
                        <i class="fas fa-sun text-yellow-500"></i>
                     </template>
                     <template x-if="!$store.theme.isDark">
                        <i class="fas fa-moon text-blue-500"></i>
                     </template>
                </button>
            </div>
        </div>
    </div>
</nav>