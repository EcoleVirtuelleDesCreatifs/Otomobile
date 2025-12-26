<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'category',
        'transmission',
        'fuel_type',
        'seats',
        'price_per_day',
        'image_url',
        'description',
        'available'
    ];

    protected $casts = [
        'price_per_day' => 'decimal:2',
        'available' => 'boolean',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
