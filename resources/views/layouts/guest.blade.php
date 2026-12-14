<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'CIVIC Platform' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }

        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-b from-white via-slate-50 to-slate-100 text-gray-900 min-h-screen flex flex-col">

    {{-- HEADER --}}
    <header class="glass-header sticky top-0 z-40 w-full h-20 flex items-center justify-between px-5 lg:px-12">
        <div class="flex items-center">
            <a href="{{ route('welcome') }}" class="flex items-center">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="CIVIC Logo"
                    class="h-8 lg:h-10 w-auto object-contain"
                >
            </a>
        </div>

        <nav class="flex items-center gap-5 lg:gap-8">
            <a href="{{ route('welcome') }}"
               class="text-[10px] lg:text-[11px] font-bold uppercase tracking-[0.2em] text-gray-500 hover:text-[#800000] transition-colors">
                Home
            </a>

            @if (Route::has('public.map'))
                <a href="{{ route('public.map') }}"
                   class="text-[10px] lg:text-[11px] font-bold uppercase tracking-[0.2em] text-gray-500 hover:text-[#800000] transition-colors">
                    Distribution
                </a>
            @endif

            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                   class="text-[10px] lg:text-[11px] font-bold uppercase tracking-[0.2em] {{ request()->routeIs('login') ? 'text-[#800000]' : 'text-gray-500' }} hover:text-[#800000] transition-colors">
                    Login
                </a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="bg-[#800000] text-white text-[9px] lg:text-[10px] font-bold uppercase tracking-[0.15em] px-4 lg:px-6 py-3 rounded-full shadow-sm hover:bg-black transition-all">
                    Get Started
                </a>
            @endif
        </nav>
    </header>

    {{-- MAIN AUTH CONTENT --}}
    <main class="flex-1 flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
