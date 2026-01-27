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
     * Determine if the seat is currently booked.
     *
     * @return bool
     */
    public function getIsBookedAttribute(): bool
    {
        return $this->bookings()
            ->whereIn('status', ['approved', 'pending'])
            ->where('end_time', '>', now())
            ->exists();
    }
}

