<div class="fixed bottom-6 left-0 right-0 z-50 flex justify-center md:hidden">
    <nav class="flex items-center gap-2 bg-white/70 backdrop-blur-xl border border-gray-100 px-6 py-3 rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)]">
        
        <a href="{{ route('welcome') }}" 
           class="flex flex-col items-center gap-1 px-4 py-1 transition-all {{ Request::routeIs('welcome') ? 'text-[#800000]' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="{{ Request::routeIs('welcome') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-[9px] font-black uppercase tracking-widest italic">Home</span>
        </a>

        <div class="h-4 w-[1px] bg-gray-200 rotate-[15deg]"></div>

        <a href="{{ route('public.about') }}" 
           class="flex flex-col items-center gap-1 px-4 py-1 transition-all {{ Request::routeIs('public.about') ? 'text-[#800000]' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-[9px] font-black uppercase tracking-widest italic">About</span>
        </a>

        <div class="h-4 w-[1px] bg-gray-200 rotate-[15deg]"></div>

        <a href="{{ route('public.map') }}" 
           class="flex flex-col items-center gap-1 px-4 py-1 transition-all {{ Request::routeIs('public.map') ? 'text-[#800000]' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span class="text-[9px] font-black uppercase tracking-widest italic">Map</span>
        </a>

        @auth
            <div class="h-4 w-[1px] bg-gray-200 rotate-[15deg]"></div>
            <a href="{{ route('user.dashboard') }}" 
               class="flex items-center justify-center ml-2 bg-[#800000] text-white p-2.5 rounded-full shadow-lg shadow-red-900/30 active:scale-90 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M13 7l5 5-5 5M6 7l5 5-5 5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        @endauth
    </nav>
</div>