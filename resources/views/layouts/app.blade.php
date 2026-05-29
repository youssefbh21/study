<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'StudyAI') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>
    </head>
    <body class="font-sans antialiased bg-[#070b13] text-gray-100 min-h-screen relative selection:bg-indigo-500 selection:text-white overflow-x-hidden">
        <!-- Glowing background blobs -->
        <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] bg-gradient-to-br from-indigo-600/15 to-purple-600/5 rounded-full blur-[120px] pointer-events-none -z-10 animate-pulse-slow"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[60vw] h-[60vw] bg-gradient-to-br from-purple-600/15 to-indigo-600/5 rounded-full blur-[150px] pointer-events-none -z-10 animate-pulse-slow"></div>
        <div class="absolute top-[30%] right-[20%] w-[30vw] h-[30vw] bg-blue-500/5 rounded-full blur-[100px] pointer-events-none -z-10"></div>

        <div class="min-h-screen flex flex-col justify-between">
            <div>
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="border-b border-white/5 bg-white/[0.02] backdrop-blur-md">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="py-10">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        @if(session('success'))
                            <div class="mb-6 p-4 rounded-xl glass-panel border-emerald-500/30 bg-emerald-500/10 text-emerald-300 flex items-center gap-3 animate-fade-in">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mb-6 p-4 rounded-xl glass-panel border-rose-500/30 bg-rose-500/10 text-rose-300 flex items-center gap-3 animate-fade-in">
                                <i data-lucide="alert-circle" class="w-5 h-5"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>
            </div>

            <!-- Footer -->
            <footer class="border-t border-white/5 bg-black/20 py-6 text-center text-sm text-gray-500">
                <div class="max-w-7xl mx-auto px-4">
                    <p>&copy; {{ date('Y') }} StudyAI. Powered by Google Gemini. Elevating learning with intelligence.</p>
                </div>
            </footer>
        </div>

        <script>
            // Initialize Lucide icons
            document.addEventListener('DOMContentLoaded', function() {
                lucide.createIcons();
            });
        </script>
    </body>
</html>
