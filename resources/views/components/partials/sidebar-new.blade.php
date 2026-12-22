<!-- Mobile Sidebar Toggle Button -->
<button onclick="toggleSidebar()" 
        id="mobile-menu-button"
        class="lg:hidden fixed top-20 left-4 z-50 p-3 text-gray-600 dark:text-gray-400 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
    </svg>
</button>

<!-- Mobile Sidebar Overlay -->
<div id="sidebar-overlay" 
     onclick="closeSidebar()"
     class="lg:hidden fixed inset-0 z-30 bg-gray-600 bg-opacity-75 hidden transition-opacity duration-300">
</div>

<!-- Sidebar -->
<aside id="sidebar" 
       class="fixed top-16 left-0 z-40 w-64 h-[calc(100vh-4rem)] bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-lg transform transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
    
    <!-- Sidebar Header -->
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Admin Panel</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400">Kelola Coffee Shop</p>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.dashboard') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
            </svg>
            <span class="font-medium">Dashboard</span>
        </a>

        <!-- Products -->
        <a href="{{ route('admin.products.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.products.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.products.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <span class="font-medium">Produk</span>
        </a>

        <!-- Reports -->
        <a href="{{ route('admin.reports.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.reports.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.reports.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <span class="font-medium">Laporan</span>
        </a>

        <!-- Tables -->
        <a href="{{ route('admin.tables.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.tables.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.tables.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <span class="font-medium">Meja</span>
        </a>

        <!-- Users -->
        <a href="{{ route('admin.users.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.users.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.users.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
            </svg>
            <span class="font-medium">Pengguna</span>
        </a>

        <!-- Footer -->
        <a href="{{ route('admin.footers.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.footers.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.footers.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <span class="font-medium">Footer</span>
        </a>

        <!-- Divider -->
        <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

        <!-- Settings Section -->
        <div class="px-4 py-2">
            <h3 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pengaturan</h3>
        </div>

        <!-- Categories (if exists) -->
        @if(Route::has('admin.categories.index'))
        <a href="{{ route('admin.categories.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('admin.categories.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('admin.categories.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
            <span class="font-medium">Kategori</span>
        </a>
        @endif

        <!-- Kitchen Orders (if exists) -->
        @if(Route::has('kitchen.orders.index'))
        <a href="{{ route('kitchen.orders.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('kitchen.orders.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('kitchen.orders.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            <span class="font-medium">Pesanan Kitchen</span>
        </a>
        @endif

        <!-- Bar Orders (if exists) -->
        @if(Route::has('kitchen.bar.index'))
        <a href="{{ route('kitchen.bar.index') }}" 
           class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-200 group {{ request()->routeIs('kitchen.bar.*') ? 'bg-orange-50 dark:bg-gray-700 text-orange-600 dark:text-orange-400' : '' }}">
            <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-orange-500 {{ request()->routeIs('kitchen.bar.*') ? 'text-orange-500' : '' }}" 
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
            </svg>
            <span class="font-medium">Pesanan Bar</span>
        </a>
        @endif

    </nav>

    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Version 1.0.0
        </div>
    </div>
</aside>

<!-- JavaScript -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const button = document.getElementById('mobile-menu-button');
        
        if (sidebar.classList.contains('-translate-x-full')) {
            // Open sidebar
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            overlay.classList.remove('hidden');
            button.classList.add('bg-orange-50', 'text-orange-600', 'border-orange-200');
        } else {
            // Close sidebar
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            overlay.classList.add('hidden');
            button.classList.remove('bg-orange-50', 'text-orange-600', 'border-orange-200');
        }
    }
    
    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const button = document.getElementById('mobile-menu-button');
        
        sidebar.classList.add('-translate-x-full');
        sidebar.classList.remove('translate-x-0');
        overlay.classList.add('hidden');
        button.classList.remove('bg-orange-50', 'text-orange-600', 'border-orange-200');
    }
    
    // Close sidebar on window resize (desktop)
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            closeSidebar();
        }
    });
</script>
