<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = [
        'booking_id',
        'transaction_id',
        'amount',
        'status',
        'reason',
        'gateway_response',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

}
