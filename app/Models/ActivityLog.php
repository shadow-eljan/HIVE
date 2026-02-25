<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'type', 'message', 'data'];

    protected $casts = [
        'data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public static function log($type, $message, $data = null)
    {
        return self::create([
            'user_id' => auth()->id(),
            'type' => $type,
            'message' => $message,
            'data' => $data,
        ]);
    }
}
