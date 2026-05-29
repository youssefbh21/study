<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
        <!-- Header -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                <i data-lucide="settings" class="w-6 h-6 text-indigo-400"></i>
                Account Settings
            </h1>
            <p class="text-sm text-gray-400">Update your profile info, modify your email address, and change your password security.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Navigation Sidebar (Visual only) -->
            <div class="md:col-span-1 space-y-2">
                <div class="p-4 rounded-xl glass-panel border border-white/5 space-y-1">
                    <button class="w-full text-left px-3 py-2 rounded-lg bg-indigo-500/10 text-indigo-300 font-semibold text-xs uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        Profile Settings
                    </button>
                    <a href="{{ route('profile.edit') }}" class="w-full text-left px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/5 transition-colors text-xs font-semibold uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                        Security & Deletion
                    </a>
                </div>
            </div>

            <!-- Settings Forms -->
            <div class="md:col-span-2 space-y-6">
                <!-- Profile Information Card -->
                <div class="p-6 rounded-2xl glass-panel border border-white/5 space-y-6">
                    <div>
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <i data-lucide="user-cog" class="w-5 h-5 text-indigo-400"></i>
                            Profile Information
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Update your account name and email address.</p>
                    </div>

                    <form action="{{ route('settings.profile') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="space-y-2">
                            <label for="name" class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Full Name</label>
                            <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-white/10 bg-[#0b0f19] text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                            @error('name')
                                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Email Address</label>
                            <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-white/10 bg-[#0b0f19] text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                            @error('email')
                                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-indigo-500 hover:bg-indigo-600 transition-colors shadow-lg shadow-indigo-500/10">
                                Save Profile
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Password Update Card -->
                <div class="p-6 rounded-2xl glass-panel border border-white/5 space-y-6">
                    <div>
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <i data-lucide="key" class="w-5 h-5 text-indigo-400"></i>
                            Update Password
                        </h2>
                        <p class="text-xs text-gray-400 mt-1">Ensure your account is using a long, random password to stay secure.</p>
                    </div>

                    <form action="{{ route('settings.password') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <!-- Current Password -->
                        <div class="space-y-2">
                            <label for="current_password" class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Current Password</label>
                            <input type="password" name="current_password" id="current_password" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-white/10 bg-[#0b0f19] text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                            @error('current_password')
                                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div class="space-y-2">
                            <label for="password" class="block text-xs font-bold text-gray-400 uppercase tracking-wider">New Password</label>
                            <input type="password" name="password" id="password" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-white/10 bg-[#0b0f19] text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                            @error('password')
                                <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div class="space-y-2">
                            <label for="password_confirmation" class="block text-xs font-bold text-gray-400 uppercase tracking-wider">Confirm Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-white/10 bg-[#0b0f19] text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all text-sm">
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-indigo-500 hover:bg-indigo-600 transition-colors shadow-lg shadow-indigo-500/10">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
