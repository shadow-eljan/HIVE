<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    use HasFactory;

    protected $fillable = [
        'coworking_table_id',
        'seat_number',
        'is_booked',
    ];

    protected $casts = [
        'is_booked' => 'boolean',
    ];

    public function table()
    {
        return $this->belongsTo(CoworkingTable::class, 'coworking_table_id');
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    /**
     * Determine if the seat is currently occupied (Legacy logic replaced by persistent column).
     */
    public function isCurrentlyBooked(): bool
    {
        return $this->bookings()
            ->whereIn('status', ['approved', 'pending'])
            ->where('start_time', '<=', now())
            ->where('end_time', '>', now())
            ->exists();
    }
}

