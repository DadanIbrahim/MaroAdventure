<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'mountain_id',
        'name',
        'duration',
        'price',
        'status',
        'description',
        'itinerary',
        'facilities_include',
        'facilities_exclude',
        'packing_list',
        'image',
    ];

    protected $casts = [
        'itinerary' => 'array',
        'facilities_include' => 'array',
        'facilities_exclude' => 'array',
        'packing_list' => 'array',
    ];

    public function mountain()
    {
        return $this->belongsTo(Mountain::class);
    }

    // Helper function for formatted price
    public function getFormattedPriceAttribute()
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            if (str_starts_with($this->image, 'http')) {
                return $this->image;
            }

            return asset('storage/'.$this->image);
        }

        return asset('assets/images/hero_mountain.jpg');
    }
}
