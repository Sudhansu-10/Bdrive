<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'name',
        'contact',
        'email',
        'city',
        'persons',
        'booking_date',
        'tourist_place_id',
        'place_name',
        'category',
        'price',
        'status',

        'public_id',
        'user_id',
        'amount',
        'payment_status',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'paid_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'price' => 'decimal:2',

        'paid_at'      => 'datetime',
        'booking_date' => 'date',
        'amount'       => 'decimal:2',

    ];

    public function touristPlace()
    {
        return $this->belongsTo(TouristPlace::class);
    }
}