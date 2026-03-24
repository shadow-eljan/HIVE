<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'type',
        'isbn',
        'pdf_path',
        'cover_image',
        'stock',
        'is_deleted',
    ];

    /**
     * Scope to return only non-deleted (active) books.
     */
    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }

    public function getCoverImageUrlAttribute()
    {
        if (!$this->cover_image) {
            return null;
        }

        if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
            return $this->cover_image;
        }

        return \Illuminate\Support\Facades\Storage::url($this->cover_image);
    }

    public function readingProgress()
    {
        return $this->hasMany(ReadingProgress::class);
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }
}

