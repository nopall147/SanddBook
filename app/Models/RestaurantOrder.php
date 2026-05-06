<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id', 
        'guest_id', 
        'total_price', 
        'status', 
        'order_id_midtrans'
    ];

    public function guest()
    {
        return $this->belongsTo(User::class, 'guest_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function details()
    {
        return $this->hasMany(RestaurantOrderDetail::class, 'restaurant_order_id');
    }
}