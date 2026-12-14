<?php

use App\Models\ProposalSubmission;
use App\Models\ProposalPeriod;
use function Livewire\Volt\{state, computed};

state([
    'program_id', 
    'proposal_link' => '', 
    'report_link' => '', 
    'selected_period_id' => null
]);

// 1. Ambil Periode Aktif untuk Program ini
$activePeriods = computed(fn () => 
    ProposalPeriod::where('program_khusus_id', $this->program_id)
        ->where('is_active', 1)
        ->where('open_at', '<=', now())
        ->where('closed_at', '>=', now())
        ->get()
);

// 2. Ambil Riwayat Pengajuan Terakhir (Untuk menentukan Flow UI)
$latestSubmission = computed(fn () => 
    ProposalSubmission::where('user_id', auth()->id())
        ->whereHas('period', function($q) {
            $q->where('program_khusus_id', $this->program_id);
        })
        ->with('period')
        ->latest()
        ->first()
);

// 3. Ambil List ID Periode yang SUDAH PERNAH diajukan oleh user (Untuk validasi)
$submittedPeriodIds = computed(fn () =>
    ProposalSubmission::where('user_id', auth()->id())
        ->pluck('proposal_period_id')
        ->toArray()
);

// FUNGSI: Kirim Proposal Baru
$submitProposal = function () {
    $this->validate([
        'proposal_link' => 'required|url', 
        'selected_period_id' => 'required'
    ]);

    // LOGIKA TAMBAHAN: Cek apakah user sudah pernah submit di periode yang dipilih
    $alreadySubmitted = ProposalSubmission::where('user_id', auth()->id())
        ->where('proposal_period_id', $this->selected_period_id)
        ->exists();

    if ($alreadySubmitted) {
        session()->flash('error', 'Anda sudah pernah mengirimkan pengajuan untuk periode ini. Tidak dapat menduplikasi pengajuan.');
        return;
    }

    // Cek apakah proses terakhir (laporan) sudah selesai jika ingin melamar periode LAIN
    $previous = $this->latestSubmission;
    if ($previous && ($previous->proposal_status !== 'approved' || $previous->report_status !== 'approved')) {
        session()->flash('error', 'Selesaikan proses laporan pengajuan Anda sebelumnya terlebih dahulu.');
        return;
    }

    ProposalSubmission::create([
        'user_id' => auth()->id(),
        'proposal_period_id' => $this->selected_period_id,
        'proposal_link' => $this->proposal_link,
        'proposal_status' => 'pending'
    ]);

    $this->reset(['proposal_link', 'selected_period_id']);
    session()->flash('success', 'Proposal berhasil dikirim!');
};

// FUNGSI: Submit Laporan
$submitReport = function ($id) {
    $this->validate(['report_link' => 'required|url']);
    $sub = ProposalSubmission::findOrFail($id);
    $sub->update(['report_link' => $this->report_link, 'report_status' => 'pending']);
    $this->reset('report_link');
    session()->flash('success', 'Laporan berhasil diunggah.');
};

// FUNGSI: Revisi Proposal
$resubmitProposal = function ($id) {
    $this->validate(['proposal_link' => 'required|url']);
    $sub = ProposalSubmission::findOrFail($id);
    $sub->update(['proposal_link' => $this->proposal_link, 'proposal_status' => 'pending']);
    $this->reset('proposal_link');
    session()->flash('success', 'Revisi proposal terkirim.');
};
?>

<div class="w-full">
    {{-- Alerts --}}
    @if(session('success')) <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-2xl text-xs font-bold border border-green-100">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-2xl text-xs font-bold border border-red-100">{{ session('error') }}</div> @endif

    @php $sub = $this->latestSubmission; @endphp

    {{-- FLOW 1: FORM PENGAJUAN BARU --}}
    @if(!$sub || ($sub->proposal_status === 'approved' && $sub->report_status === 'approved'))
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-black uppercase tracking-widest text-gray-800 mb-6">Ajukan Proposal</h2>
            
            @if($this->activePeriods->isEmpty())
                <div class="p-10 text-center border-2 border-dashed rounded-2xl text-gray-400 font-bold uppercase">Periode Sedang Ditutup</div>
            @else
                <div class="space-y-4">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Pilih Periode</label>
                    <select wire:model="selected_period_id" class="w-full border-gray-200 rounded-2xl p-4 text-sm">
                        <option value="">-- Pilih Periode --</option>
                        @foreach($this->activePeriods as $p)
                            {{-- Disable pilihan jika ID periode sudah ada di riwayat user --}}
                            @php $isUsed = in_array($p->id, $this->submittedPeriodIds); @endphp
                            <option value="{{ $p->id }}" {{ $isUsed ? 'disabled' : '' }}>
                                {{ $p->name }} {{ $isUsed ? '(SUDAH DIIKUTI)' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <input type="url" wire:model="proposal_link" placeholder="Link GDrive Proposal" class="w-full border-gray-200 rounded-2xl p-4 text-sm">
                    
                    <button wire:click="submitProposal" class="w-full bg-[#800000] text-white py-4 rounded-2xl font-black text-xs tracking-widest uppercase shadow-xl">
                        KIRIM PROPOSAL
                    </button>
                </div>
            @endif
        </div>

    {{-- FLOW 2: PROPOSAL REVIEW / REVISI --}}
    @elseif($sub->proposal_status !== 'approved')
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-black text-gray-800 uppercase">Review Proposal</h2>
                <span class="px-4 py-1 rounded-full text-[10px] font-black uppercase {{ $sub->proposal_status == 'pending' ? 'bg-blue-100 text-blue-600' : 'bg-orange-100 text-orange-600' }}">
                    {{ $sub->proposal_status }}
                </span>
            </div>

            @if($sub->proposal_notes)
                <div class="bg-gray-50 p-4 rounded-xl mb-6 border-l-4 border-[#800000]">
                    <p class="text-[10px] font-black text-gray-400 uppercase mb-1">Catatan Admin:</p>
                    <p class="text-sm italic">"{{ $sub->proposal_notes }}"</p>
                </div>
            @endif

            @if($sub->proposal_status !== 'pending')
                <input type="url" wire:model="proposal_link" placeholder="Link Perbaikan..." class="w-full border-gray-200 rounded-2xl p-4 text-sm mb-4">
                <button wire:click="resubmitProposal({{ $sub->id }})" class="w-full bg-gray-900 text-white py-4 rounded-2xl font-black text-xs tracking-widest uppercase">KIRIM REVISI</button>
            @else
                <p class="text-center text-sm text-gray-400 italic py-4 tracking-tight">Admin sedang meninjau proposal Anda untuk periode <b>{{ $sub->period->name }}</b>.</p>
            @endif
        </div>

    {{-- FLOW 3: PROPOSAL ACC, WAJIB LAPORAN --}}
    @elseif($sub->proposal_status === 'approved' && $sub->report_status !== 'approved')
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-green-100">
            <h2 class="text-xl font-black text-green-600 uppercase mb-2">Proposal Approved!</h2>
            <p class="text-sm text-gray-500 mb-8">Segera unggah laporan akhir Anda untuk menyelesaikan periode <b>{{ $sub->period->name }}</b>.</p>

            @if($sub->report_notes)
                <div class="bg-orange-50 p-4 rounded-xl mb-6 border-l-4 border-orange-500">
                    <p class="text-[10px] font-black text-orange-400 uppercase mb-1">Revisi Laporan:</p>
                    <p class="text-sm italic">"{{ $sub->report_notes }}"</p>
                </div>
            @endif

            @if(is_null($sub->report_link) || $sub->report_status === 'revision')
                <div class="space-y-4">
                    <input type="url" wire:model="report_link" placeholder="Link Laporan Akhir..." class="w-full border-gray-200 rounded-2xl p-4 text-sm">
                    <button wire:click="submitReport({{ $sub->id }})" class="w-full bg-green-600 text-white py-4 rounded-2xl font-black text-xs tracking-widest uppercase">UPLOAD LAPORAN</button>
                </div>
            @else
                <div class="p-6 bg-blue-50 rounded-2xl text-center border border-blue-100">
                    <p class="text-sm text-blue-700 font-bold uppercase tracking-widest">Laporan Direview</p>
                    <p class="text-[10px] text-blue-400 mt-1 uppercase font-black">Tuntas periode ini untuk bisa melamar periode selanjutnya.</p>
                </div>
            @endif
        </div>
    @endif
</div>