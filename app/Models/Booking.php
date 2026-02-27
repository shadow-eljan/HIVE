<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'start_time',
        'end_time',
        'bookable_id',
        'bookable_type',
        'fine_amount',
        'extension_requested',
        'extension_status',
        'pardon_reason',
        'is_pardoned',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function calculateFine(): int
    {
        if ($this->status !== 'out' || !$this->end_time) {
            return 0;
        }

        $due = \Carbon\Carbon::parse($this->end_time)->startOfDay();
        $now = now()->startOfDay();

        if ($now->lte($due)) {
            return 0;
        }

        $daysLate = $due->diffInDays($now);
        $finePerDay = \App\Models\PlatformSetting::get('default_fine_per_day', 15);
        return (int) ($daysLate * $finePerDay);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookable()
    {
        return $this->morphTo();
    }
}

