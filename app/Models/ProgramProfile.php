<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramProfile extends Model
{
    use HasFactory;

    /**
     * Pastikan semua kolom baru masuk ke dalam fillable
     * agar bisa disimpan menggunakan ProgramProfile::create atau update.
     */
    protected $fillable = [
        'user_id',
        'program_name',
        'address',
        'province',
        'city_regency',
        'district',
        'village',
        'latitude',
        'longitude',
        
        'coordinator_name',
        'coordinator_phone',
        'main_photo',
        
        // Kolom Baru
        'issue_image',
        'issue_title',
        'issue_summary',
        'facilitator_names',
        
        'is_completed',
    ];

    /**
     * Casting status agar terbaca sebagai boolean murni di aplikasi.
     */
    protected $casts = [
        'is_completed' => 'boolean',
    ];

    /**
     * Relasi ke User (Owner dari Profil ini).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor untuk mendapatkan URL foto utama.
     * Penggunaan: <img src="{{ $profile->photo_url }}">
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->main_photo) {
            return asset('storage/' . $this->main_photo);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->program_name) . '&background=random&color=fff';
    }

    /**
     * Accessor Baru untuk mendapatkan URL gambar isu.
     * Penggunaan: <img src="{{ $profile->issue_image_url }}">
     */
    public function getIssueImageUrlAttribute()
    {
        if ($this->issue_image) {
            return asset('storage/' . $this->issue_image);
        }

        // Placeholder jika gambar isu belum diupload
        return 'https://placehold.co/600x400/800000/FFF?text=No+Image';
    }

    /**
     * Helper untuk mendapatkan alamat lengkap dalam satu baris.
     */
    public function getFullAddressAttribute()
    {
        return "{$this->address}, Desa {$this->village}, Kec. {$this->district}, {$this->city_regency}, {$this->province}";
    }
}