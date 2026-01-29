<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoworkingTable extends Model
{
    use HasFactory;

    protected $fillable = ['table_number', 'is_active'];

    public function seats()
    {
        return $this->hasMany(Seat::class);
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function isCurrentlyBooked(): bool
    {
        return $this->bookings()
            ->whereIn('status', ['approved', 'pending'])
            ->where('start_time', '<=', now())
            ->where('end_time', '>', now())
            ->exists();
    }
}

