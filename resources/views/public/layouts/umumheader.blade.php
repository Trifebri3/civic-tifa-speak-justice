<header id="main-header" class="glass-nav sticky top-0 z-50 w-full h-20 flex items-center bg-white/80 backdrop-blur-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 w-full flex items-center justify-between">

        {{-- Logo Section --}}
        <div class="flex items-center gap-6 lg:gap-10">
            <a href="/" class="flex items-center transition-transform active:scale-95 group">
                <img src="{{ asset('images/logo.png') }}"
                     alt="CIVIC Logo"
                     class="h-7 sm:h-9 w-auto object-contain transition-opacity group-hover:opacity-80">
            </a>

            {{-- Navigasi Desktop --}}
            <nav class="hidden md:flex items-center space-x-8">
                <a href="{{ route('welcome') }}" class="text-[10px] font-black uppercase tracking-[0.2em] {{ Request::routeIs('welcome') ? 'text-[#800000]' : 'text-slate-800' }} hover:text-[#800000] transition-colors italic">Home</a>
                <a href="{{ route('public.about') }}" class="text-[10px] font-black uppercase tracking-[0.2em] {{ Request::routeIs('public.about') ? 'text-[#800000]' : 'text-slate-400' }} hover:text-[#800000] transition-colors italic">About</a>
                <a href="{{ route('public.map') }}" class="text-[10px] font-black uppercase tracking-[0.2em] {{ Request::routeIs('public.map') ? 'text-[#800000]' : 'text-slate-400' }} hover:text-[#800000] transition-colors italic">Distribution</a>
            </nav>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center gap-4">
            <div class="hidden sm:flex items-center gap-4">
                @auth
                    <a href="{{ route('user.dashboard') }}"
                       class="group flex items-center gap-3 bg-white border border-gray-100 px-4 py-2 rounded-full shadow-sm hover:shadow-md transition-all">
                        <span class="text-[10px] font-black uppercase tracking-widest text-[#800000]">Go to App</span>
                        <div class="h-6 w-6 rounded-full bg-[#800000] flex items-center justify-center text-white transition-transform group-hover:rotate-12">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13 7l5 5-5 5M6 7l5 5-5 5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-black transition-colors">Login</a>
                    <a href="{{ route('register') }}"
                       class="bg-[#800000] text-white text-[10px] font-black uppercase tracking-[0.2em] px-6 py-3 rounded-full shadow-lg shadow-red-900/20 hover:scale-105 transition-all active:scale-95 italic">
                        Get Started
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <button id="mobile-menu-button" class="md:hidden p-2 rounded-xl bg-gray-50 text-slate-800 transition-colors focus:outline-none">
                <svg id="icon-hamburger" class="w-6 h-6 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M4 6h16M4 12h16m-7 6h7" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <svg id="icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M6 18L18 6M6 6l12 12" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-menu" class="hidden absolute top-20 left-0 w-full bg-white border-b border-gray-100 shadow-2xl md:hidden overflow-hidden transition-all duration-300">
        <div class="px-6 py-8 space-y-6">
            <nav class="flex flex-col space-y-5">
                <a href="{{ route('welcome') }}" class="text-[11px] font-black uppercase tracking-[0.3em] text-slate-800 italic">Home</a>
                <a href="{{ route('public.about') }}" class="text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 italic">About</a>
                <a href="{{ route('public.map') }}" class="text-[11px] font-black uppercase tracking-[0.3em] text-slate-400 italic">Distribution</a>
            </nav>
            <div class="pt-6 border-t border-gray-50 flex flex-col gap-4">
                @auth
                    <a href="{{ route('user.dashboard') }}" class="w-full text-center bg-[#800000] text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest italic shadow-lg shadow-red-900/20">Go to App</a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center text-[10px] font-black uppercase tracking-widest text-slate-500">Login</a>
                    <a href="{{ route('register') }}" class="w-full text-center bg-[#800000] text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest italic shadow-lg shadow-red-900/20">Get Started</a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const iconHam = document.getElementById('icon-hamburger');
        const iconClose = document.getElementById('icon-close');

        btn.addEventListener('click', function () {
            const isHidden = menu.classList.contains('hidden');
            
            if (isHidden) {
                // Open Menu
                menu.classList.remove('hidden');
                iconHam.classList.add('hidden');
                iconHam.classList.remove('block');
                iconClose.classList.add('block');
                iconClose.classList.remove('hidden');
            } else {
                // Close Menu
                menu.classList.add('hidden');
                iconHam.classList.remove('hidden');
                iconHam.classList.add('block');
                iconClose.classList.remove('block');
                iconClose.classList.add('hidden');
            }
        });

        // Menutup menu jika klik di luar area menu (Optional tapi bagus untuk UX)
        document.addEventListener('click', function (event) {
            if (!btn.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
                iconHam.classList.remove('hidden');
                iconHam.classList.add('block');
                iconClose.classList.remove('block');
                iconClose.classList.add('hidden');
            }
        });
    });
</script>