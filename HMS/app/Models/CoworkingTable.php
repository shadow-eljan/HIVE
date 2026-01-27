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
}

