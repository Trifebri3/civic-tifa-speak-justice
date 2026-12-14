<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProposalSubmission extends Model
{
    protected $fillable = [
        'user_id', 'proposal_period_id', 
        'proposal_link', 'proposal_status', 'proposal_notes',
        'report_link', 'report_status', 'report_notes'
    ];

    // Relasi ke User
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Periode
    public function period() {
        return $this->belongsTo(ProposalPeriod::class, 'proposal_period_id');
    }

    /**
     * Cek apakah user memiliki proposal yang laporannya belum di-approve.
     */
    public static function hasUnfinishedReport($userId)
    {
        return self::where('user_id', $userId)
            ->where(function($query) {
                $query->where('report_status', '!=', 'approved')
                      ->orWhereNull('report_link');
            })->exists();
    }
}