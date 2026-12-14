<?php

use App\Models\ProposalPeriod;
use App\Models\ProgramKhusus; // Pastikan Model ini ada
use function Livewire\Volt\{state, computed};

state([
    'program_id' => '',
    'name' => '',
    'open_at' => '',
    'closed_at' => '',
    'is_edit' => false,
    'selected_id' => null
]);

// Mengambil data dengan kolom 'nama_program'
$periods = computed(fn () => ProposalPeriod::with('programKhusus')->latest()->get());
$programs = computed(fn () => ProgramKhusus::where('is_active', 1)->get());

$save = function () {
    $this->validate([
        'program_id' => 'required',
        'name' => 'required',
        'open_at' => 'required|date',
        'closed_at' => 'required|date|after:open_at',
    ]);

    $data = [
        'program_khusus_id' => $this->program_id,
        'name' => $this->name,
        'open_at' => $this->open_at,
        'closed_at' => $this->closed_at,
    ];

    if ($this->is_edit) {
        ProposalPeriod::find($this->selected_id)->update($data);
    } else {
        ProposalPeriod::create($data);
    }

    $this->reset(['program_id', 'name', 'open_at', 'closed_at', 'is_edit', 'selected_id']);
    session()->flash('message', 'Periode berhasil diperbarui!');
};

$edit = function ($id) {
    $p = ProposalPeriod::find($id);
    $this->selected_id = $id;
    $this->program_id = $p->program_khusus_id;
    $this->name = $p->name;
    $this->open_at = \Carbon\Carbon::parse($p->open_at)->format('Y-m-d\TH:i');
    $this->closed_at = \Carbon\Carbon::parse($p->closed_at)->format('Y-m-d\TH:i');
    $this->is_edit = true;
};
?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl shadow-sm h-fit">
        <h3 class="font-bold mb-4 text-[#800000]">Konfigurasi Periode</h3>
        <div class="space-y-4">
            <div>
                <label class="text-[10px] font-black uppercase text-gray-400">Pilih Program Khusus</label>
                <select wire:model="program_id" class="w-full border-gray-200 p-2 rounded-lg text-sm focus:ring-[#800000]">
                    <option value="">-- Pilih Program --</option>
                    @foreach($this->programs as $pg)
                        {{-- DISINI: Menggunakan nama_program sesuai tabel anda --}}
                        <option value="{{ $pg->id }}">{{ $pg->nama_program }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="text-[10px] font-black uppercase text-gray-400">Nama Periode</label>
                <input type="text" wire:model="name" class="w-full border-gray-200 p-2 rounded-lg text-sm" placeholder="Contoh: Gelombang 1">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400">Buka</label>
                    <input type="datetime-local" wire:model="open_at" class="w-full border-gray-200 p-2 rounded-lg text-xs">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-400">Tutup</label>
                    <input type="datetime-local" wire:model="closed_at" class="w-full border-gray-200 p-2 rounded-lg text-xs">
                </div>
            </div>

            <button wire:click="save" class="w-full bg-[#800000] text-white py-2 rounded-lg font-black text-xs tracking-widest hover:bg-red-900 transition-colors">
                {{ $is_edit ? 'PERBARUI PERIODE' : 'AKTIFKAN PERIODE' }}
            </button>
        </div>
    </div>

    <div class="md:col-span-2 bg-white p-6 rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="text-[10px] font-black text-gray-400 uppercase border-b">
                    <th class="text-left pb-3">Program</th>
                    <th class="text-left pb-3">Periode</th>
                    <th class="text-left pb-3">Status Waktu</th>
                    <th class="text-center pb-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($this->periods as $pd)
                <tr class="text-sm">
                    <td class="py-4">
                        {{-- DISINI: Menggunakan nama_program --}}
                        <span class="font-bold text-gray-800">{{ $pd->programKhusus->nama_program ?? 'Program Terhapus' }}</span>
                    </td>
                    <td class="py-4 text-gray-600">{{ $pd->name }}</td>
                    <td class="py-4">
                        <div class="text-[10px] space-y-1">
                            <div class="flex items-center gap-1 text-green-600">
                                <div class="w-1 h-1 bg-green-600 rounded-full"></div>
                                {{ $pd->open_at }}
                            </div>
                            <div class="flex items-center gap-1 text-red-600">
                                <div class="w-1 h-1 bg-red-600 rounded-full"></div>
                                {{ $pd->closed_at }}
                            </div>
                        </div>
                    </td>
                    <td class="py-4 text-center">
                        <button wire:click="edit({{ $pd->id }})" class="p-2 hover:bg-gray-50 rounded-full text-[#800000]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>