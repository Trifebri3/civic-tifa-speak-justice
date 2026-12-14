<?php

use App\Models\ProposalSubmission;
use App\Models\ProposalPeriod;
use function Livewire\Volt\{state, computed};

state(['selectedId' => null, 'notes' => '', 'filterPeriod' => '']);

$periods = computed(fn () => ProposalPeriod::latest()->get());

// Query khusus: Hanya ambil yang proposal_status-nya 'approved'
$reports = computed(function () {
    return ProposalSubmission::with(['user', 'period'])
        ->where('proposal_status', 'approved') // Syarat wajib
        ->whereNotNull('report_link')         // Sudah kirim laporan
        ->when($this->filterPeriod, fn($q) => $q->where('proposal_period_id', $this->filterPeriod))
        ->latest()
        ->get();
});

$updateReport = function ($id, $status) {
    $submission = ProposalSubmission::findOrFail($id);
    $submission->update([
        'report_status' => $status,
        'report_notes' => $this->notes
    ]);

    $this->reset(['selectedId', 'notes']);
    session()->flash('message', 'Status Laporan Berhasil Diperbarui!');
};

$cancel = function () {
    $this->reset(['selectedId', 'notes']);
};
?>

<div class="space-y-4">
    <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm">
        <select wire:model.live="filterPeriod" class="text-xs border-gray-200 rounded-lg p-2">
            <option value="">Semua Periode</option>
            @foreach($this->periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
        
        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
            Total Laporan: {{ $this->reports->count() }}
        </span>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr class="text-[10px] font-black text-gray-400 uppercase text-left">
                    <th class="p-4">User / Periode</th>
                    <th class="p-4">Link Laporan</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($this->reports as $report)
                <tr class="hover:bg-gray-50/50">
                    <td class="p-4">
                        <div class="font-bold text-gray-800">{{ $report->user->name }}</div>
                        <div class="text-[9px] text-[#800000] font-black uppercase">{{ $report->period->name }}</div>
                    </td>
                    <td class="p-4">
                        <a href="{{ $report->report_link }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 font-bold text-xs hover:underline">
                             BUKA LAPORAN <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </td>
                    <td class="p-4">
                        @php
                            $badge = match($report->report_status) {
                                'approved' => 'bg-green-100 text-green-700',
                                'revision' => 'bg-orange-100 text-orange-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <span class="px-2 py-1 rounded text-[9px] font-black uppercase {{ $badge }}">
                            {{ $report->report_status }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <button wire:click="$set('selectedId', {{ $report->id }})" class="bg-[#800000] text-white text-[10px] font-black px-4 py-2 rounded-lg tracking-widest">
                            REVIEW
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Modal Review Laporan --}}
    @if($selectedId)
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-2xl">
            <h3 class="text-lg font-black text-gray-800 uppercase tracking-tight mb-4">Review Laporan Akhir</h3>
            
            <textarea wire:model="notes" rows="4" class="w-full border-gray-200 rounded-xl text-sm p-3 mb-4" placeholder="Berikan catatan revisi atau alasan jika ditolak..."></textarea>

            <div class="grid grid-cols-3 gap-2 mb-4">
                <button wire:click="updateReport({{ $selectedId }}, 'approved')" class="bg-green-600 text-white py-2 rounded-lg text-[10px] font-black uppercase">Approve</button>
                <button wire:click="updateReport({{ $selectedId }}, 'revision')" class="bg-orange-500 text-white py-2 rounded-lg text-[10px] font-black uppercase">Revisi</button>
                <button wire:click="updateReport({{ $selectedId }}, 'rejected')" class="bg-red-600 text-white py-2 rounded-lg text-[10px] font-black uppercase">Tolak</button>
            </div>
            
            <button wire:click="cancel" class="w-full text-[10px] font-black text-gray-400 uppercase tracking-widest">Batal</button>
        </div>
    </div>
    @endif
</div>