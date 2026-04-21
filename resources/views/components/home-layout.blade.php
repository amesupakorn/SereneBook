<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SereneBook') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-serene-text bg-serene-bg antialiased selection:bg-serene-primary/10">
        <div class="min-h-screen">
            <!-- Navigation -->
            <nav class="fixed top-0 w-full z-50 glassmorphism">
                <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                    <div class="flex items-center gap-8">
                        <a href="/" class="flex items-center gap-2">
                             <x-application-logo class="w-10 h-10 fill-current text-serene-primary" />
                             <span class="font-display font-bold text-xl tracking-tight text-serene-primary">SereneBook</span>
                        </a>
                        
                        <div class="hidden md:flex items-center gap-6">
                            <a href="#" class="text-sm font-medium hover:text-serene-primary transition-colors">Services</a>
                            <a href="#" class="text-sm font-medium hover:text-serene-primary transition-colors">Process</a>
                            <a href="#" class="text-sm font-medium hover:text-serene-primary transition-colors">About</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-serene-primary hover:underline">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium hover:text-serene-primary transition-colors">Sign in</a>
                                <a href="{{ route('register') }}" class="px-5 py-2.5 bg-serene-primary text-white text-sm font-semibold rounded-full ambient-shadow hover:bg-serene-primary-dim transition-all">Get Started</a>
                            @endauth
                        @endif
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="bg-serene-surface-low py-20">
                <div class="max-w-7xl mx-auto px-6 text-center">
                    <p class="text-sm opacity-60">© {{ date('Y') }} SereneBook. High-end editorial booking experience.</p>
                </div>
            </footer>
        </div>
    </body>
</html>
