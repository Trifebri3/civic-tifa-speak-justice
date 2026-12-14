<?php

use App\Models\ProposalSubmission;
use App\Models\ProposalPeriod;
use function Livewire\Volt\{state, computed, with};

state([
    'selectedId' => null, 
    'notes' => '', 
    'statusType' => 'proposal',
    'filterPeriod' => '' // State untuk filter periode
]);

// Ambil semua periode untuk dropdown filter
$periods = computed(fn () => ProposalPeriod::latest()->get());

// Ambil submissions berdasarkan filter
$submissions = computed(function () {
    return ProposalSubmission::with(['user', 'period'])
        ->when($this->filterPeriod, fn($q) => $q->where('proposal_period_id', $this->filterPeriod))
        ->latest()
        ->get();
});

$updateStatus = function ($id, $type, $newStatus) {
    $submission = ProposalSubmission::findOrFail($id);
    
    if ($type === 'proposal') {
        $submission->update([
            'proposal_status' => $newStatus,
            'proposal_notes' => $this->notes
        ]);
    } else {
        $submission->update([
            'report_status' => $newStatus,
            'report_notes' => $this->notes
        ]);
    }

    $this->reset(['selectedId', 'notes']);
    session()->flash('message', 'Status berhasil diperbarui.');
};

// Fungsi Download CSV
$downloadExport = function () {
    $data = $this->submissions;
    $filename = "rekap_proposal_" . now()->format('Ymd_His') . ".csv";
    
    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $callback = function() use ($data) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['Nama User', 'Periode', 'Link Proposal', 'Status Proposal', 'Catatan Proposal', 'Link Laporan', 'Status Laporan', 'Catatan Laporan']);

        foreach ($data as $row) {
            fputcsv($file, [
                $row->user->name,
                $row->period->name,
                $row->proposal_link,
                $row->proposal_status,
                $row->proposal_notes,
                $row->report_link,
                $row->report_status,
                $row->report_notes,
            ]);
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
};

$cancel = function () {
    $this->reset(['selectedId', 'notes']);
};

?>

<div class="space-y-6">
    <div class="bg-white p-6 rounded-xl shadow-sm">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Manajemen Pengajuan</h2>
                <p class="text-xs text-gray-500">Total: {{ $this->submissions->count() }} pengajuan ditemukan</p>
            </div>
            
            <div class="flex items-center gap-3">
                {{-- Filter Periode --}}
                <select wire:model.live="filterPeriod" class="text-xs border-gray-200 rounded-lg p-2 focus:ring-[#800000]">
                    <option value="">Semua Periode</option>
                    @foreach($this->periods as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>

                {{-- Tombol Download --}}
                <button wire:click="downloadExport" class="flex items-center gap-2 bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-green-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    DOWNLOAD DATA
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-xs font-bold">
                {{ session('message') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-[10px] font-black text-gray-400 uppercase border-b text-left">
                        <th class="pb-3">User & Program</th>
                        <th class="pb-3">Proposal</th>
                        <th class="pb-3">Laporan Akhir</th>
                        <th class="pb-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($this->submissions as $sub)
                        <tr>
                            <td class="py-4">
                                <div class="font-bold text-gray-800">{{ $sub->user->name }}</div>
                                <div class="text-[10px] text-gray-400 uppercase tracking-tighter">{{ $sub->period->name }}</div>
                            </td>
                            <td class="py-4">
                                <a href="{{ $sub->proposal_link }}" target="_blank" class="text-[#800000] text-xs font-bold underline">BUKA LINK</a>
                                <div class="mt-1">
                                    @php 
                                        $colors = ['approved' => 'bg-green-100 text-green-700', 'revision' => 'bg-orange-100 text-orange-700', 'rejected' => 'bg-red-100 text-red-700', 'pending' => 'bg-gray-100 text-gray-700'];
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $colors[$sub->proposal_status] ?? 'bg-gray-100' }}">
                                        {{ $sub->proposal_status }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4">
                                @if($sub->report_link)
                                    <a href="{{ $sub->report_link }}" target="_blank" class="text-[#800000] text-xs font-bold underline">BUKA LAPORAN</a>
                                    <div class="mt-1">
                                        <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase {{ $colors[$sub->report_status] ?? 'bg-gray-100' }}">
                                            {{ $sub->report_status }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-gray-300 text-[10px] italic">Belum submit laporan</span>
                                @endif
                            </td>
                            <td class="py-4 text-center">
                                <button wire:click="$set('selectedId', {{ $sub->id }})" class="bg-gray-900 text-white text-[10px] font-bold px-3 py-1.5 rounded-lg hover:bg-black transition">
                                    MANAGE
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- MODAL MANAGE STATUS --}}
    @if($selectedId)
    <div class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-1">Update Status Pengajuan</h3>
                <p class="text-xs text-gray-500 mb-6">Pilih bagian yang ingin di-review</p>
                
                <div class="space-y-4">
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400">Target Review</label>
                        <select wire:model="statusType" class="w-full border-gray-200 p-2.5 rounded-xl text-sm focus:ring-[#800000]">
                            <option value="proposal">PROPOSAL (TAHAP 1)</option>
                            <option value="report">LAPORAN (TAHAP 2)</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400">Catatan / Alasan</label>
                        <textarea wire:model="notes" rows="3" placeholder="Tulis catatan revisi atau alasan penolakan..." class="w-full border-gray-200 p-2.5 rounded-xl text-sm"></textarea>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <button wire:click="updateStatus({{ $selectedId }}, '{{ $statusType }}', 'approved')" class="bg-green-600 text-white py-2 rounded-lg text-[10px] font-bold uppercase hover:bg-green-700">Setujui</button>
                        <button wire:click="updateStatus({{ $selectedId }}, '{{ $statusType }}', 'revision')" class="bg-orange-500 text-white py-2 rounded-lg text-[10px] font-bold uppercase hover:bg-orange-600">Revisi</button>
                        <button wire:click="updateStatus({{ $selectedId }}, '{{ $statusType }}', 'rejected')" class="bg-red-600 text-white py-2 rounded-lg text-[10px] font-bold uppercase hover:bg-red-700">Tolak</button>
                    </div>
                    
                    <button wire:click="cancel" class="w-full py-2 text-xs font-bold text-gray-400 hover:text-gray-600 transition">BATAL</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>