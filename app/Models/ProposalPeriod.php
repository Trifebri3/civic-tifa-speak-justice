<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalPeriod extends Model
{
    protected $fillable = [
        'program_khusus_id', 
        'name', 
        'open_at', 
        'closed_at', 
        'is_active'
    ];

    // Relasi ke Program Khusus
public function programKhusus()
    {
        // Menunjuk ke Model ProgramKhusus
        return $this->belongsTo(ProgramKhusus::class, 'program_khusus_id');
    }

    public function submissions()
    {
        return $this->hasMany(ProposalSubmission::class);
    }

    // Helper untuk cek apakah periode sedang buka
    public function isOpen()
    {
        $now = now();
        return $this->is_active && $now->between($this->open_at, $this->closed_at);
    }
}
