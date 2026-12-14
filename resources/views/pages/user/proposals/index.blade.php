@component('pages.user.layouts.app')
    <div class="py-12 bg-[#fafafa]">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-2xl font-black uppercase tracking-widest text-gray-900 mb-2">
                Pengajuan: {{ $program->nama_program }}
            </h1>
            
            {{-- Mengirim ID program ke dalam komponen --}}
            @livewire('user.proposal-submission', ['program_id' => $program->id])
        </div>
    </div>
@endcomponent