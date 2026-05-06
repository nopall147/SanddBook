<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
 protected $fillable = [
    'user_id',
    'room_type_id',
    'check_in',
    'check_out',
    'position',
    'total_price',
    'phone_number',
    'status',
];

    public function guest() {
        return $this->belongsTo(User::class, 'guest_id');
    }

    public function roomType() {
        return $this->belongsTo(RoomType::class, 'room_id');
    }
}