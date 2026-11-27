<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PackageBooking extends Model
{
    protected $fillable = [
        'public_id',
        'package_id',
        'user_id',

        'name',
        'contact',
        'email',
        'city',
        'persons',
        'booking_date',

        'amount',
        'currency',
        'status',

        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'paid_at',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'amount'       => 'decimal:2',
        'paid_at'      => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (PackageBooking $booking) {
            $booking->public_id = $booking->public_id ?: (string) Str::uuid();
        });
    }

    /** URL mein id ki jagah public_id use hoga */
    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}