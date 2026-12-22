<!-- Modern User Form with Gradient and Glass Effect -->
<div class="relative">
    <!-- Background Gradient -->
    <div class="absolute inset-0 bg-gradient-to-br from-purple-400 via-pink-500 to-red-500 rounded-2xl blur-xl opacity-20 dark:opacity-10"></div>
    
    <!-- Form Container -->
    <div class="relative w-full bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 dark:border-gray-700/50 p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
            </div>
            <h2 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                {{ isset($user) ? 'Edit User' : 'Add User' }}
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mt-2">{{ isset($user) ? 'Update user information' : 'Create a new user account' }}</p>
        </div>

        <form 
            action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}" 
            method="POST" 
            class="grid grid-cols-1 md:grid-cols-2 gap-6"
        >
            @csrf
            @if(isset($user))
                @method('PUT')
            @endif

            <!-- Name -->
            <div class="space-y-2">
                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Full Name
                    </span>
                </label>
                <input type="text" name="name" id="name" required
                    class="block w-full px-4 py-3 rounded-xl border-0 ring-1 ring-gray-200 dark:ring-gray-700 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 transition-all duration-200"
                    placeholder="Enter full name"
                    value="{{ old('name', $user->name ?? '') }}">
                @error('name')
                    <span class="text-xs text-red-500 flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Email -->
            <div class="space-y-2">
                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Email Address
                    </span>
                </label>
                <input type="email" name="email" id="email" required
                    class="block w-full px-4 py-3 rounded-xl border-0 ring-1 ring-gray-200 dark:ring-gray-700 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 transition-all duration-200"
                    placeholder="Enter email address"
                    value="{{ old('email', $user->email ?? '') }}">
                @error('email')
                    <span class="text-xs text-red-500 flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Password -->
            <div class="space-y-2">
                <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        Password {{ isset($user) ? '(optional)' : '' }}
                    </span>
                </label>
                <input type="password" name="password" id="password"
                    class="block w-full px-4 py-3 rounded-xl border-0 ring-1 ring-gray-200 dark:ring-gray-700 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 transition-all duration-200"
                    placeholder="{{ isset($user) ? 'Leave blank to keep current' : 'Enter password' }}"
                    {{ isset($user) ? '' : 'required' }}>
                @error('password')
                    <span class="text-xs text-red-500 flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="space-y-2">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Confirm Password
                    </span>
                </label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="block w-full px-4 py-3 rounded-xl border-0 ring-1 ring-gray-200 dark:ring-gray-700 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:ring-2 focus:ring-purple-500 transition-all duration-200"
                    placeholder="Confirm password"
                    {{ isset($user) ? '' : 'required' }}>
                @error('password_confirmation')
                    <span class="text-xs text-red-500 flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Roles -->
            <div class="space-y-2">
                <label for="roles" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                    <span class="flex items-center">
                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        User Roles
                    </span>
                </label>
                <select name="roles[]" id="roles" multiple required
                    class="block w-full px-4 py-3 rounded-xl border-0 ring-1 ring-gray-200 dark:ring-gray-700 bg-white/50 dark:bg-gray-800/50 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-purple-500 transition-all duration-200">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}"
                            @if(isset($user) && $user->roles->contains('name', $role->name)) selected @endif
                            class="py-2 px-4">
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 dark:text-gray-400">Hold Ctrl/Cmd to select multiple roles</p>
                @error('roles')
                    <span class="text-xs text-red-500 flex items-center mt-1">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Active Status -->
            <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <label for="is_active" class="text-sm font-semibold text-gray-700 dark:text-gray-200">Account Status</label>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Enable or disable user account</p>
                        </div>
                    </div>
                    <div class="relative">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            class="sr-only peer"
                            {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}>
                        <label for="is_active" class="relative flex h-6 w-11 cursor-pointer items-center justify-center rounded-full bg-gray-300 peer-checked:bg-purple-500 transition-colors duration-200">
                            <span class="sr-only">Toggle active status</span>
                            <span class="h-4 w-4 rounded-full bg-white shadow transform peer-checked:translate-x-2.5 -translate-x-2.5 transition-transform duration-200"></span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="md:col-span-2 pt-4">
                <button type="submit" class="w-full group relative flex items-center justify-center px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-200">
                    <svg class="w-5 h-5 mr-2 group-hover:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ isset($user) ? 'Update User' : 'Create User' }}
                </button>
            </div>
        </form>
    </div>
</div>
