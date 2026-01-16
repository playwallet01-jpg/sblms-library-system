<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomReservation extends Model
{
    protected $fillable = [
        'user_id',
        'room_name',
        'reservation_date',
        'start_time',
        'end_time',
        'purpose',
        'status',
        'notes',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(RegisteredUsers::class, 'user_id');
    }
}
