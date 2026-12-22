<nav x-data="{ open: false }" class="text-gray-900 dark:text-gray-200 bg-white dark:bg-gray-800 border-b border-gray-100 fixed w-full z-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo class="block h-9 w-auto fill-current" />
                </a>
                <div class="hidden sm:flex sm:ml-10 space-x-8">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <button @click="$store.theme.toggle()" class="px-3 py-1 rounded bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-white">
                    <template x-if="$store.theme.isDark">☀️ Light</template>
                    <template x-if="!$store.theme.isDark">🌙 Dark</template>
                </button>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button>{{ Auth::user()->name }}</button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>
