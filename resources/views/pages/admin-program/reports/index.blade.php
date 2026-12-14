@component('pages.admin-program.layouts.app')
    <div class="py-12 bg-[#fafafa] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 uppercase tracking-widest">Management Laporan Akhir</h1>
                <p class="text-sm text-gray-500">Review dan validasi link laporan yang dikirimkan oleh user.</p>
            </div>

            {{-- Memanggil Komponen Volt Laporan --}}
            @livewire('admin.report-manager')
        </div>
    </div>
@endcomponent