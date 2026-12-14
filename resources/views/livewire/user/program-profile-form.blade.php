<?php

use App\Models\ProgramProfile;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;

new class extends Component {
    use WithFileUploads;

    public $profile;

    // Form States
    public $program_name, $address, $province, $city_regency, $district, $village;
    public $latitude, $longitude, $coordinator_name, $coordinator_phone, $main_photo;
    
    // New States (Variabel Baru)
    public $issue_title, $issue_summary, $facilitator_names, $issue_image;
    
    public $existing_photo;
    public $existing_issue_image;

    public function mount()
    {
        $this->profile = ProgramProfile::where('user_id', auth()->id())->first();

        if ($this->profile) {
            $this->program_name = $this->profile->program_name;
            $this->address = $this->profile->address;
            $this->province = $this->profile->province;
            $this->city_regency = $this->profile->city_regency;
            $this->district = $this->profile->district;
            $this->village = $this->profile->village;
            $this->latitude = $this->profile->latitude;
            $this->longitude = $this->profile->longitude;
            $this->coordinator_name = $this->profile->coordinator_name;
            $this->coordinator_phone = $this->profile->coordinator_phone;
            $this->existing_photo = $this->profile->main_photo;
            
            // Mengambil data variabel baru dari database
            $this->issue_title = $this->profile->issue_title;
            $this->issue_summary = $this->profile->issue_summary;
            $this->facilitator_names = $this->profile->facilitator_names;
            $this->existing_issue_image = $this->profile->issue_image;
        }
    }

    // Fungsi untuk menerima koordinat dari JavaScript HP
    public function setLocation($lat, $lng)
    {
        $this->latitude = $lat;
        $this->longitude = $lng;
    }

    public function saveProfile()
    {
        $this->validate([
            'program_name' => 'required|min:5|string',
            'address' => 'required|string',
            'province' => 'required|string',
            'city_regency' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
            'coordinator_name' => 'required|string',
            'coordinator_phone' => 'required|numeric',
            'main_photo' => $this->profile ? 'nullable|image|max:2048' : 'required|image|max:2048',
            
            // Validasi variabel baru
            'issue_title' => 'required|string|max:255',
            'issue_summary' => 'required|string',
            'facilitator_names' => 'required|string',
            'issue_image' => $this->profile ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ]);

        $data = [
            'program_name' => $this->program_name,
            'address' => $this->address,
            'province' => $this->province,
            'city_regency' => $this->city_regency,
            'district' => $this->district,
            'village' => $this->village,
            'latitude' => str_replace(',', '.', $this->latitude),
            'longitude' => str_replace(',', '.', $this->longitude),
            'coordinator_name' => $this->coordinator_name,
            'coordinator_phone' => $this->coordinator_phone,
            
            // MENYIMPAN VARIABEL BARU KE DATABASE
            'issue_title' => $this->issue_title,
            'issue_summary' => $this->issue_summary,
            'facilitator_names' => $this->facilitator_names,
            
            'is_completed' => true,
        ];

        // Upload Foto Utama
        if ($this->main_photo) {
            $data['main_photo'] = $this->main_photo->store('program-photos', 'public');
        }

        // Upload Gambar Isu
        if ($this->issue_image) {
            $data['issue_image'] = $this->issue_image->store('issue-photos', 'public');
        }

        $this->profile = ProgramProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            $data
        );

        session()->flash('message', 'Profil Program Berhasil Disimpan!');
    }
}; ?>

<div class="max-w-5xl mx-auto pb-20">
    {{-- Alert --}}
    @if (session()->has('message'))
        <div class="mb-8 p-5 bg-emerald-50 text-emerald-700 rounded-[2rem] border border-emerald-100 font-black italic text-xs uppercase tracking-[0.2em] flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white rounded-[3.5rem] shadow-2xl shadow-slate-200/50 border border-gray-50 overflow-hidden">
        {{-- Header Form --}}
        <div class="bg-slate-900 p-12 text-white relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-4xl font-black italic uppercase tracking-tighter mb-2">Registration</h2>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.3em] italic">Official Program Identity & Profile</p>
            </div>
            <div class="absolute top-0 right-0 p-8 opacity-10">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg>
            </div>
        </div>

        <form wire:submit.prevent="saveProfile" class="p-12 space-y-10">
            {{-- Section 1: Identity --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-6">
                    <h3 class="text-[11px] font-black uppercase italic text-[#800000] tracking-[0.2em] border-b border-gray-100 pb-2">Program Identity</h3>
                    <div>
                        <label class="text-[10px] font-black uppercase italic text-slate-400 ml-2 mb-1 block">Nama Program / Kelompok</label>
                        <input type="text" wire:model="program_name" class="w-full rounded-2xl border-gray-100 focus:border-black focus:ring-0 text-sm p-4 bg-gray-50/50 font-bold text-slate-700" placeholder="Nama Program">
                        @error('program_name') <span class="text-[9px] text-red-500 font-bold uppercase mt-1 ml-2">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-black uppercase italic text-slate-400 ml-2 mb-1 block">Koordinator</label>
                            <input type="text" wire:model="coordinator_name" class="w-full rounded-2xl border-gray-100 focus:border-black focus:ring-0 text-sm p-4 bg-gray-50/50 font-bold text-slate-700">
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase italic text-slate-400 ml-2 mb-1 block">WhatsApp No.</label>
                            <input type="text" wire:model="coordinator_phone" class="w-full rounded-2xl border-gray-100 focus:border-black focus:ring-0 text-sm p-4 bg-gray-50/50 font-bold text-slate-700">
                        </div>
                    </div>
                </div>
                <div class="space-y-6">
                    <h3 class="text-[11px] font-black uppercase italic text-[#800000] tracking-[0.2em] border-b border-gray-100 pb-2">Main Documentation</h3>
                    <div class="relative group">
                        <div class="w-full h-44 rounded-[2rem] border-2 border-dashed border-gray-200 flex flex-col items-center justify-center bg-gray-50/50 hover:bg-gray-100 transition-all overflow-hidden">
                            @if ($main_photo)
                                <img src="{{ $main_photo->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif ($existing_photo)
                                <img src="{{ asset('storage/' . $existing_photo) }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                <span class="text-[9px] font-black uppercase text-gray-400 italic">Upload Photo</span>
                            @endif
                            <input type="file" wire:model="main_photo" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 2: Issue & Facilitators --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 pt-6">
                <div class="space-y-6">
                    <h3 class="text-[11px] font-black uppercase italic text-[#800000] tracking-[0.2em] border-b border-gray-100 pb-2">Issue Detail</h3>
                    <div>
                        <label class="text-[10px] font-black uppercase italic text-slate-400 ml-2 mb-1 block">Fokus Isu / Masalah</label>
                        <input type="text" wire:model="issue_title" class="w-full rounded-2xl border-gray-100 focus:border-black focus:ring-0 text-sm p-4 bg-gray-50/50 font-bold text-slate-700" placeholder="Judul Isu">
                        @error('issue_title') <span class="text-[9px] text-red-500 font-bold uppercase mt-1 ml-2">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase italic text-slate-400 ml-2 mb-1 block">Penjelasan Singkat Isu</label>
                        <textarea wire:model="issue_summary" class="w-full rounded-2xl border-gray-100 focus:border-black focus:ring-0 text-sm p-4 bg-gray-50/50 font-bold text-slate-700" rows="4"></textarea>
                        @error('issue_summary') <span class="text-[9px] text-red-500 font-bold uppercase mt-1 ml-2">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase italic text-slate-400 ml-2 mb-1 block">Fasilitator (Bisa Samaran)</label>
                        <input type="text" wire:model="facilitator_names" class="w-full rounded-2xl border-gray-100 focus:border-black focus:ring-0 text-sm p-4 bg-gray-50/50 font-bold text-slate-700">
                    </div>
                </div>
                <div class="space-y-6">
                    <h3 class="text-[11px] font-black uppercase italic text-[#800000] tracking-[0.2em] border-b border-gray-100 pb-2">Issue Photo</h3>
                    <div class="relative group">
                        <div class="w-full h-72 rounded-[2rem] border-2 border-dashed border-gray-200 flex flex-col items-center justify-center bg-gray-50/50 hover:bg-gray-100 transition-all overflow-hidden">
                            @if ($issue_image)
                                <img src="{{ $issue_image->temporaryUrl() }}" class="w-full h-full object-cover">
                            @elseif ($existing_issue_image)
                                <img src="{{ asset('storage/' . $existing_issue_image) }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                                <span class="text-[9px] font-black uppercase text-gray-400 italic">Upload Issue Image</span>
                            @endif
                            <input type="file" wire:model="issue_image" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Section 3: Location --}}
            <div class="space-y-6 pt-6" x-data="{ loading: false }">
                <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-gray-100 pb-2 gap-4">
                    <h3 class="text-[11px] font-black uppercase italic text-[#800000] tracking-[0.2em]">Location Details</h3>
                    <button type="button" onclick="findMyCoordinates()" @click="loading = true" class="group flex items-center gap-3 text-[10px] font-black uppercase italic bg-slate-900 hover:bg-[#800000] text-white px-5 py-2.5 rounded-full transition-all duration-300">
                        <span x-show="!loading">Ambil Koordinat dari HP</span>
                        <span x-show="loading">Mendeteksi Satelit...</span>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" wire:model="province" placeholder="Provinsi" class="w-full rounded-2xl border-gray-100 text-sm p-4 bg-gray-50/50 font-bold">
                    <input type="text" wire:model="city_regency" placeholder="Kota" class="w-full rounded-2xl border-gray-100 text-sm p-4 bg-gray-50/50 font-bold">
                    <input type="text" wire:model="district" placeholder="Kecamatan" class="w-full rounded-2xl border-gray-100 text-sm p-4 bg-gray-50/50 font-bold">
                    <input type="text" wire:model="village" placeholder="Desa" class="w-full rounded-2xl border-gray-100 text-sm p-4 bg-gray-50/50 font-bold">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <textarea wire:model="address" class="md:col-span-2 w-full rounded-2xl border-gray-100 text-sm p-4 bg-gray-50/50 font-bold" rows="3" placeholder="Alamat Lengkap"></textarea>
                    <div class="space-y-4">
                        <input type="text" wire:model="latitude" class="w-full rounded-2xl border-gray-100 bg-slate-100 font-black text-[#800000] p-4 text-sm" placeholder="Latitude">
                        <input type="text" wire:model="longitude" class="w-full rounded-2xl border-gray-100 bg-slate-100 font-black text-[#800000] p-4 text-sm" placeholder="Longitude">
                    </div>
                </div>
            </div>

            <div class="pt-10">
                <button type="submit" class="w-full bg-slate-900 text-white py-6 rounded-[2.5rem] font-black italic uppercase tracking-[0.3em] hover:bg-black transition-all shadow-2xl">
                    Update Program Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function findMyCoordinates() {
        if (!navigator.geolocation) { alert("Geolocation tidak didukung"); return; }
        navigator.geolocation.getCurrentPosition(
            (pos) => { 
                @this.call('setLocation', pos.coords.latitude, pos.coords.longitude); 
                alert("Lokasi Terdeteksi!");
            },
            (err) => { alert("Gagal ambil lokasi. Periksa GPS Anda."); window.location.reload(); },
            { enableHighAccuracy: true, timeout: 8000 }
        );
    }
</script>