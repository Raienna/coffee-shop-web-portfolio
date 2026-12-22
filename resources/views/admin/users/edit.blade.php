<x-admin-layout>
<div class="min-h-screen bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-600/10 to-pink-600/10"></div>
        <div class="relative px-6 py-12">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                    Edit User
                </h1>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    Update user information and role permissions
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-6 py-8">
        <!-- Navigation Breadcrumb -->
        <nav class="mb-8">
            <div class="flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
                <a href="{{ route('admin.users.index') }}" class="hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Users
                </a>
                <span>/</span>
                <span class="text-gray-900 dark:text-gray-100 font-medium">Edit {{ $user->name }}</span>
            </div>
        </nav>

        <!-- Form Container -->
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="px-8 py-6 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Edit User Information</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update user details and permissions</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="p-8">
                @include('admin.users.form', ['user' => $user, 'roles' => $roles])
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.showToast('{{ session('success') }}', 'success');
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            window.showToast('{{ session('error') }}', 'error');
        });
    </script>
@endif
</x-admin-layout>
