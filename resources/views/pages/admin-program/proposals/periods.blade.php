@component('pages.admin-program.layouts.app')
    <div class="py-12 bg-[#fafafa] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Manajemen Periode Proposal</h1>
                <p class="text-sm text-gray-600">Atur waktu buka dan tutup pengajuan proposal untuk setiap program khusus.</p>
            </div>

            {{-- Memanggil Komponen Livewire Volt --}}
            @livewire('admin.proposal-period-manager')
            
        </div>
    </div>
@endcomponent