<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class RoomType extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'category_id',
        'property_name',
        'price',
        'price_breakfast',
        'location',
        'description',
        'capacity',
        'image',
    ];

    protected static function booted()
    {
        static::addGlobalScope('hotel', function (Builder $builder) {
            if (Auth::check() && Auth::user()->role === 'manager') {
                $builder->where('hotel_id', Auth::user()->hotel_id);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function rooms()
    {
        return $this->hasMany(Room::class, 'room_type_id');
    }

public function hotel()
{
    return $this->belongsTo(Hotel::class, 'hotel_id');
}
}