<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_type_id',
        'room_number',
        'status',
    ];

    /**
     * Relasi ke RoomType
     * Pastikan nama kolom di database adalah 'room_type_id'
     */
    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'room_type_id')->withDefault([
            'property_name' => 'Tipe Tidak Ditemukan'
        ]);
    }
}