<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
     protected $fillable = [
        'code', 'discount_type', 'discount_value',
        'package_id', 'agency_id', 'expiry_date',
        'usage_limit', 'used_count'
    ];

    public function isExpired()
    {
        return $this->expiry_date && now()->greaterThan($this->expiry_date);
    }

    public function calculateDiscount($price)
    {
        if ($this->discount_type === 'percent') {
            return ($price * $this->discount_value) / 100;
        }
        return $this->discount_value;
    }

     public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expiry_date')
            ->orWhere('expiry_date', '>=', now());
        });
    }

     protected $casts = [
        'expiry_date' => 'datetime',
    ];


}
