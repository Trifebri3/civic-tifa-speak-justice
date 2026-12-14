<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Welcome' }} | CIVIC Platform</title>

    {{-- Asset Laravel --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Alpine.js (Wajib agar @click navigasi jalan) --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @livewireStyles

    <style>
        :root {
            --primary-maroon: #800000;
            --luxury-gold: #b8860b;
            --soft-bg: #ffffff;
        }

        body {
            background-color: var(--soft-bg);
            color: #1a1a1a;
            scroll-behavior: smooth;
            -webkit-tap-highlight-color: transparent;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        [x-cloak] { display: none !important; }

        @media (max-width: 768px) {
            main { padding-bottom: 100px; }
        }

        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #f1f1f1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--primary-maroon); }
    </style>
</head>
<body class="font-sans antialiased">

    {{-- HEADER DISATUKAN DI SINI --}}
    <header x-data="{ mobileMenuOpen: false }" class="glass-nav sticky top-0 z-50 w-full h-20 flex items-center">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full flex items-center justify-between">
            
            {{-- Logo Section --}}
            <div class="flex items-center gap-8">
                <a href="/" class="flex items-center gap-3 sm:gap-4 transition-transform active:scale-95 group">

                    <img src="{{ asset('images/logo.png') }}" alt="CIVIC Logo" class="h-7 sm:h-9 w-auto object-contain transition-opacity group-hover:opacity-80">
                </a>

                {{-- Navigasi Desktop --}}
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('welcome') }}" class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('welcome') ? 'text-[#800000]' : 'text-slate-400' }} hover:text-[#800000] transition-colors italic">Home</a>
                    <a href="{{ route('public.about') }}" class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('public.about') ? 'text-[#800000]' : 'text-slate-400' }} hover:text-[#800000] transition-colors italic">About</a>
                    <a href="{{ route('public.map') }}" class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('public.map') ? 'text-[#800000]' : 'text-slate-400' }} hover:text-[#800000] transition-colors italic">Distribution</a>
                </nav>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-4">
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="group flex items-center gap-3 bg-white border border-gray-100 px-4 py-2 rounded-full shadow-sm hover:shadow-md transition-all">
                            <span class="text-[10px] font-black uppercase tracking-widest text-[#800000]">Go to App</span>
                            <div class="h-6 w-6 rounded-full bg-[#800000] flex items-center justify-center text-white transition-transform group-hover:rotate-12">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7l5 5-5 5M6 7l5 5-5 5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-black transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-[#800000] text-white text-[10px] font-black uppercase tracking-[0.2em] px-6 py-3 rounded-full shadow-lg shadow-red-900/20 hover:scale-105 transition-all active:scale-95 italic">Get Started</a>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-slate-800 bg-gray-50 rounded-xl">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16m-7 6h7" stroke-width="2.5" stroke-linecap="round"/></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>

        {{-- Mobile Overlay --}}
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             x-cloak
             class="absolute top-20 left-0 w-full bg-white border-b border-gray-100 shadow-xl md:hidden py-6 px-8 space-y-6">
            <nav class="flex flex-col space-y-4">
                <a href="{{ route('welcome') }}" class="text-[11px] font-black uppercase tracking-widest text-slate-800 italic">Home</a>
                <a href="{{ route('public.about') }}" class="text-[11px] font-black uppercase tracking-widest text-slate-400 italic">About</a>
                <a href="{{ route('public.map') }}" class="text-[11px] font-black uppercase tracking-widest text-slate-400 italic">Distribution</a>
            </nav>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main>
        {{ $slot }}
    </main>

    {{-- FOOTER BIASA --}}
    @include('public.layouts.umumfooter')

    {{-- FOOTER NAV MENGAMBANG (HANYA HP) --}}
    @include('public.layouts.footer-nav')

    @livewireScripts

    <script>
        // Logika tambahan jika diperlukan tanpa Alpine
    </script>
</body>
</html>