@component('public.layouts.appumum')

<div class="min-h-screen bg-slate-900 pb-20">
    {{-- Header / Navigation --}}
    <div class="max-w-5xl mx-auto pt-8 px-6">
        <a href="{{ route('public.map') }}" class="inline-flex items-center gap-2 text-white/60 hover:text-white transition-all group">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            <span class="text-sm font-bold tracking-widest uppercase">Kembali ke Peta</span>
        </a>
    </div>

    {{-- Main Content Card --}}
    <div class="max-w-5xl mx-auto mt-6 px-4">
        <div class="bg-white rounded-[3.5rem] overflow-hidden shadow-2xl border border-white/20">
            
            {{-- DOUBLE PHOTO SECTION --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 p-2 bg-slate-100">
                <div class="relative h-[400px] group overflow-hidden rounded-tl-[3rem] rounded-bl-[1rem] md:rounded-bl-[3rem]">
                    <img src="{{ $program->issue_image ? asset('storage/'.$program->issue_image) : asset('images/banner.png') }}" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                         alt="Visual Isu">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-8">
                        <span class="bg-[#800000] text-white text-[8px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Kondisi Isu Lapangan</span>
                    </div>
                </div>

                <div class="relative h-[400px] group overflow-hidden rounded-tr-[3rem] rounded-br-[1rem] md:rounded-br-[3rem]">
                    <img src="{{ $program->main_photo ? asset('storage/'.$program->main_photo) : asset('images/banner.png') }}" 
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" 
                         alt="Visual Program">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-8">
                        <span class="bg-slate-900 text-white text-[8px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Dokumentasi Kegiatan</span>
                    </div>
                </div>
            </div>

            <div class="p-12">
                <div class="mb-10">
                    {{-- TAMPILKAN JUDUL ISU DENGAN GAYA DASHBOARD --}}
                    <div class="inline-flex items-center gap-3 bg-red-50 text-[#800000] px-6 py-2 rounded-full mb-4 border border-red-100">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-red-600"></span>
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em]">Fokus Isu Utama</span>
                    </div>
                    
                    <h1 class="text-slate-900 text-2xl font-black italic uppercase leading-tight tracking-tighter">
                        {{ $program->issue_title ?? 'Isu Belum Terdefinisi' }}
                    </h1>
                    <p class="text-slate-400 font-bold uppercase tracking-[0.4em] text-[10px] mt-4 italic">
                        Project ID: {{ $program->program_name }}
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-2 space-y-10">
                        {{-- PENJELASAN SINGKAT --}}
                        <div class="bg-slate-50 p-10 rounded-[3rem] border border-slate-100 relative">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="w-12 h-1 bg-[#800000]"></div>
                                <h2 class="text-xl font-bold uppercase tracking-tighter text-slate-800">Analisis Latar Belakang</h2>
                            </div>
                            <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-lg italic">
                                "{!! nl2br(e($program->issue_summary)) !!}"
                            </div>

                        </div>

                        {{-- INFO WILAYAH --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center gap-5 p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                                <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-lg">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Titik Pantau</p>
                                    <p class="text-sm font-bold text-slate-800">{{ $program->village }}, {{ $program->city_regency }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-5 p-6 bg-white rounded-3xl border border-slate-100 shadow-sm">
                                <div class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white shadow-lg">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Koordinat GPS</p>
                                    <p class="text-sm font-bold text-slate-800">{{ $program->latitude }}, {{ $program->longitude }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- SIDEBAR --}}

                </div>
            </div>
        </div>
    </div>
</div>

@endcomponent