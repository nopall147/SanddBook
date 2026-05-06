<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantMenu extends Model
{
    protected $fillable = [
        'name',
        'hotel_id',
        'price',
        'description',
        'restaurant_name',
        'foto_url',
    ];
}