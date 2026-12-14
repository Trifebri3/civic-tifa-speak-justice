<?php

use App\Models\SuratSubmission;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $selectedSurat;
    public $nomor_surat, $tanggal_surat;
    public $isModalOpen = false;
    
    // State untuk Preview Detail (Modal)
    public $selectedForPreview = null;
    public $isPreviewOpen = false;

    public function openApproveModal($id)
    {
        $this->selectedSurat = SuratSubmission::findOrFail($id);
        $this->nomor_surat = $this->selectedSurat->nomor_surat;
        // Default tanggal hari ini
        $this->tanggal_surat = now()->format('Y-m-d');
        $this->isModalOpen = true;
    }

    public function openPreviewModal($id)
    {
        $this->selectedForPreview = SuratSubmission::with('user')->findOrFail($id);
        $this->isPreviewOpen = true;
    }

    public function closePreview()
    {
        $this->isPreviewOpen = false;
        $this->selectedForPreview = null;
    }

    public function approve()
    {
        $this->validate([
            'nomor_surat' => 'required|string',
            'tanggal_surat' => 'required|date',
        ]);

        $this->selectedSurat->update([
            'nomor_surat' => $this->nomor_surat,
            'tanggal_surat' => $this->tanggal_surat,
            'status' => 'approved',
            'processed_by' => auth()->id(),
        ]);

        $this->isModalOpen = false;
        session()->flash('message', 'Surat Berhasil Disetujui!');
    }

    public function reject($id)
    {
        $surat = SuratSubmission::findOrFail($id);
        $surat->update(['status' => 'rejected', 'processed_by' => auth()->id()]);
        session()->flash('error', 'Surat Ditolak.');
    }

    public function with()
    {
        return [
            'submissions' => SuratSubmission::with('user')->latest()->paginate(10),
        ];
    }
}; ?>

<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="flex justify-between items-center mb-10 bg-black p-8 rounded-[3rem] text-white shadow-2xl">
        <div>
            <h1 class="text-3xl font-black italic uppercase leading-none">Manajemen Surat</h1>
            <p class="text-[10px] font-bold opacity-60 mt-2 uppercase tracking-[0.3em]">Institut Hijau Indonesia • Admin Panel</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.surat.export.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 px-6 py-3 rounded-2xl text-[10px] font-black uppercase italic transition-all">Export Excel</a>
            <a href="{{ route('admin.surat.export.pdf') }}" target="_blank" class="bg-[#800000] hover:bg-red-900 px-6 py-3 rounded-2xl text-[10px] font-black uppercase italic transition-all">Export PDF</a>
        </div>
    </div>

    <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 italic">Pengaju / Wilayah</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 italic text-center">Status</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 italic text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($submissions as $s)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="p-6">
                        <div class="font-black text-sm text-slate-800 uppercase italic">{{ $s->user->name }}</div>
                        <div class="text-[10px] font-bold text-[#800000] uppercase italic">{{ $s->wilayah_kegiatan }}</div>
                    </td>
                    <td class="p-6 text-center">
                        <span class="px-4 py-2 rounded-full border-2 {{ $s->status_badge }} text-[9px] font-black uppercase italic">
                            {{ $s->status }}
                        </span>
                    </td>
                    <td class="p-6 text-right flex justify-end items-center gap-3">
                        
                        <button wire:click="openPreviewModal({{ $s->id }})" class="text-slate-400 hover:text-black transition-all" title="Lihat Detail Data">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>

                        {{-- Admin bisa melihat PDF kapan saja untuk mengecek layout --}}
                        <a href="{{ route('user.surat.download', $s->id) }}" target="_blank" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl text-[9px] font-black uppercase italic hover:bg-black hover:text-white transition-all shadow-sm">
                            Preview PDF
                        </a>

                        @if($s->status === 'pending')
                            <div class="h-8 w-[1px] bg-slate-100 mx-1"></div>
                            <button wire:click="openApproveModal({{ $s->id }})" class="bg-[#800000] text-white px-5 py-2 rounded-xl text-[10px] font-black uppercase italic shadow-lg shadow-red-900/20 hover:scale-105 transition-all">Approve</button>
                            <button onclick="confirm('Tolak surat ini?') || event.stopImmediatePropagation()" wire:click="reject({{ $s->id }})" class="bg-slate-100 text-slate-400 px-5 py-2 rounded-xl text-[10px] font-black uppercase italic hover:bg-red-500 hover:text-white transition-all">Reject</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-6 bg-slate-50">
            {{ $submissions->links() }}
        </div>
    </div>

    @if($isPreviewOpen && $selectedForPreview)
    <div class="fixed inset-0 bg-black/80 backdrop-blur-md flex items-center justify-center z-[60] p-4">
        <div class="bg-white w-full max-w-2xl rounded-[3rem] shadow-2xl relative overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-10 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-black italic uppercase text-slate-800 leading-none">Detail Data</h2>
                    <p class="text-[10px] font-bold text-[#800000] uppercase tracking-[0.2em] mt-1">Verifikasi sebelum approval</p>
                </div>
                <button wire:click="closePreview" class="bg-slate-100 p-3 rounded-full text-slate-400 hover:text-red-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-10 overflow-y-auto">
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1 italic">Nama Pengaju</label>
                        <p class="font-bold text-slate-800 uppercase italic">{{ $selectedForPreview->user->name }}</p>
                    </div>
                    <div>
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1 italic">Lokasi Kegiatan</label>
                        <p class="font-bold text-[#800000] uppercase italic">{{ $selectedForPreview->wilayah_kegiatan }}</p>
                    </div>
                    <div>
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1 italic">Waktu Pelaksanaan</label>
                        <p class="font-bold text-slate-800 italic text-sm">{{ $selectedForPreview->hari_tanggal }}</p>
                    </div>
                    <div>
                        <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-1 italic">Tempat Spesifik</label>
                        <p class="font-bold text-slate-800 italic text-sm uppercase">{{ $selectedForPreview->tempat_pelaksanaan }}</p>
                    </div>
                </div>

                <div class="p-6 bg-slate-50 rounded-3xl border border-slate-100 mb-8">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest block mb-2 italic text-center">Status Saat Ini</label>
                    <div class="flex flex-col items-center gap-2">
                        <span class="px-6 py-2 rounded-full border-2 {{ $selectedForPreview->status_badge }} text-[10px] font-black uppercase italic">
                            {{ $selectedForPreview->status }}
                        </span>
                        @if($selectedForPreview->nomor_surat)
                            <p class="text-xs font-black text-slate-800 mt-2">No: {{ $selectedForPreview->nomor_surat }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('user.surat.download', $selectedForPreview->id) }}" target="_blank" class="flex-1 py-4 bg-black text-white text-center rounded-2xl font-black uppercase italic text-xs shadow-xl">
                        Buka Draft PDF
                    </a>
                    @if($selectedForPreview->status === 'pending')
                    <button wire:click="closePreview(); openApproveModal({{ $selectedForPreview->id }})" class="flex-1 py-4 bg-[#800000] text-white rounded-2xl font-black uppercase italic text-xs shadow-xl shadow-red-900/30">
                        Proses Approval
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($isModalOpen)
    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-[70] p-4">
        <div class="bg-white w-full max-w-md rounded-[3rem] p-10 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-[#800000]"></div>
            <h2 class="text-2xl font-black italic uppercase text-slate-800 mb-6">Penomoran Surat</h2>
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic">Input Nomor Surat Resmi</label>
                    <input type="text" wire:model="nomor_surat" placeholder="Contoh: CE/001/UND/III/2026" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 text-sm font-bold focus:border-[#800000] outline-none transition-all">
                    @error('nomor_surat') <span class="text-[9px] text-red-500 font-bold ml-2">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-slate-400 ml-2 italic">Tanggal Surat Diterbitkan</label>
                    <input type="date" wire:model="tanggal_surat" class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 text-sm font-bold focus:border-[#800000] outline-none transition-all">
                </div>
                <div class="flex gap-3 pt-4">
                    <button wire:click="$set('isModalOpen', false)" class="flex-1 py-4 bg-slate-100 text-slate-500 rounded-2xl font-black uppercase italic text-xs">Batal</button>
                    <button wire:click="approve" class="flex-1 py-4 bg-[#800000] text-white rounded-2xl font-black uppercase italic text-xs shadow-lg shadow-red-900/20">Simpan & Approve</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>