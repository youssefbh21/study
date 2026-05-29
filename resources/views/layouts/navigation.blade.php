<nav x-data="{ open: false }" class="glass-panel border-b border-white/10 sticky top-0 z-50 bg-[#070b13]/60 backdrop-blur-lg">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-xl tracking-wider text-white font-outfit">
                        <span class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white text-base shadow-lg shadow-indigo-500/30">AI</span>
                        <span class="bg-gradient-to-r from-white via-gray-200 to-gray-400 bg-clip-text text-transparent">StudyAI</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('dashboard') ? 'border-indigo-500 text-white font-semibold text-glow-indigo' : 'border-transparent text-gray-400 hover:text-gray-200 hover:border-gray-700' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 me-2"></i>
                        {{ __('Dashboard') }}
                    </a>
                    
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('courses.*') ? 'border-indigo-500 text-white font-semibold text-glow-indigo' : 'border-transparent text-gray-400 hover:text-gray-200 hover:border-gray-700' }}">
                        <i data-lucide="book-open" class="w-4 h-4 me-2"></i>
                        {{ __('My Courses') }}
                    </a>

                    <a href="{{ route('courses.create') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out {{ request()->routeIs('courses.create') ? 'border-indigo-500 text-white font-semibold text-glow-indigo' : 'border-transparent text-gray-400 hover:text-gray-200 hover:border-gray-700' }}">
                        <i data-lucide="upload-cloud" class="w-4 h-4 me-2"></i>
                        {{ __('Upload') }}
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="ms-3 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-white/5 text-sm leading-4 font-medium rounded-xl text-gray-300 bg-white/5 hover:text-white hover:bg-white/10 focus:outline-none transition ease-in-out duration-150">
                                <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold me-2">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div>{{ Auth::user()->name }}</div>

                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <!-- Custom drop-down options style -->
                            <div class="bg-slate-900 border border-white/10 rounded-xl overflow-hidden shadow-2xl">
                                <x-dropdown-link :href="route('settings.index')" class="hover:bg-white/5 text-gray-300 hover:text-white flex items-center py-2.5">
                                    <i data-lucide="settings" class="w-4 h-4 me-2"></i>
                                    {{ __('Settings') }}
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('profile.edit')" class="hover:bg-white/5 text-gray-300 hover:text-white flex items-center py-2.5">
                                    <i data-lucide="user" class="w-4 h-4 me-2"></i>
                                    {{ __('My Profile') }}
                                </x-dropdown-link>

                                <hr class="border-white/5">

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault();
                                                        this.closest('form').submit();"
                                            class="hover:bg-rose-500/10 text-rose-400 hover:text-rose-300 flex items-center py-2.5">
                                        <i data-lucide="log-out" class="w-4 h-4 me-2"></i>
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 focus:outline-none focus:bg-white/10 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-950 border-t border-white/5">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-300 hover:text-white">
                <span class="flex items-center"><i data-lucide="layout-dashboard" class="w-4 h-4 me-2"></i> {{ __('Dashboard') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')" class="text-gray-300 hover:text-white">
                <span class="flex items-center"><i data-lucide="book-open" class="w-4 h-4 me-2"></i> {{ __('My Courses') }}</span>
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('courses.create')" :active="request()->routeIs('courses.create')" class="text-gray-300 hover:text-white">
                <span class="flex items-center"><i data-lucide="upload-cloud" class="w-4 h-4 me-2"></i> {{ __('Upload') }}</span>
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/5">
            <div class="px-4 flex items-center">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-500 flex items-center justify-center text-white text-sm font-bold me-3">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div>
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('settings.index')" class="text-gray-300 hover:text-white">
                    <span class="flex items-center"><i data-lucide="settings" class="w-4 h-4 me-2"></i> {{ __('Settings') }}</span>
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300 hover:text-white">
                    <span class="flex items-center"><i data-lucide="user" class="w-4 h-4 me-2"></i> {{ __('My Profile') }}</span>
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-rose-400 hover:text-rose-300">
                        <span class="flex items-center"><i data-lucide="log-out" class="w-4 h-4 me-2"></i> {{ __('Log Out') }}</span>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
