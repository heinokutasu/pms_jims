<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'user_id', 'amount',
        'payment_method', 'payment_date', 'reference_number', 'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    public function booking() { return $this->belongsTo(Booking::class); }
    public function user()    { return $this->belongsTo(User::class); }

    public function getMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash'     => 'Cash',
            'transfer' => 'Bank Transfer',
            default    => $this->payment_method,
        };
    }
}
