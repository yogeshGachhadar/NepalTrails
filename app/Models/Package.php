<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'location', 'price', 'image', 'duration', 'description', 'includes',
        'gallery_images','virtual_tour','latitude','longitude','agency_id'];

        /**
     * Cast JSON fields to arrays automatically.
     */
    protected $casts = [
        'gallery_images' => 'array',
        'includes' => 'array',
    ];

    public function agency()
    {
        return $this->belongsTo(User::class, 'agency_id');
    }

    public function panoramas()
    {
        return $this->hasMany(Panorama::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function wishlistedBy()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function promos()
    {
        return $this->hasMany(Promo::class, 'package_id');
    }

      public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

}
