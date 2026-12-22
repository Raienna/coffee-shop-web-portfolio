<nav x-data="{ open: false }" class="fixed top-0 left-0 w-full backdrop-blur-lg bg-white/95 dark:bg-gray-900/95 shadow-lg z-50 border-b border-orange-100 dark:border-gray-700">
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
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 text-sm transition-colors duration-200 flex items-center">
               dashboard
          </a>
          <a href="{{ route('admin.products.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 text-sm transition-colors duration-200 flex items-center">
               produk
          </a>
          <a href="{{ route('admin.reports.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 text-sm transition-colors duration-200 flex items-center">
               laporan
          </a>
          <a href="{{ route('admin.tables.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 text-sm transition-colors duration-200 flex items-center">
               meja
          </a>
          <a href="{{ route('admin.users.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 text-sm transition-colors duration-200 flex items-center">
               pengguna
          </a>
          <a href="{{ route('admin.footers.index') }}" class="text-gray-700 dark:text-gray-300 hover:text-orange-600 dark:hover:text-orange-400 text-sm transition-colors duration-200 flex items-center">
               footer
          </a>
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

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="flex items-center gap-2 px-3 py-2 text-sm bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-all duration-200 shadow-sm">
                        <i class="fa-solid fa-circle-user"></i>
                        {{ Auth::user()->name }}
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                            Log Out
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</div>
</nav>
