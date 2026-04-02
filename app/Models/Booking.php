<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED  = 'refunded';


    protected $fillable = [
        'user_id',
        'package_id',
        'name',
        'email',
        'phone',
        'adults',
        'children',
        'booking_date',
        'checkout_date',
        'payment_option',
        'promo_code',
        'discount',
        'final_amount',
        'total_amount',
        'discount_amount',
        'amount_charged',
        'remaining_amount',
        'status',
        'transaction_id',
        'payment_gateway',
        'paid_amount',
        'payment_verified_at',
    ];

    // Relationships
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function refunds()
    {
        return $this->hasMany(\App\Models\Refund::class);
    }
}
