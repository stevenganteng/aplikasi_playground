<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Playground extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'owner_id',
        'name',
        'image',
        'description',
        'address',
        'latitude',
        'longitude',
        'price_per_hour',
        'open_time',
        'close_time',
        'is_featured',
        'type',
    ];

    /**
     * Owner (user) of the playground.
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /**
     * Bookings for this playground.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Reviews for this playground.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

