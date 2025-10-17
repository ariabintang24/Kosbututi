<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'room_id',
        'user_id',
        'status',
        'start_date',
        'duration',
        'total_amount',
        'snap_token',
    ];

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['pending', 'active']);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
