<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'ktp_number', 'full_name', 'phone', 'email',
        'address','nationality'
    ];

    public function bookings()       { return $this->hasMany(Booking::class); }
    public function activeBooking()  {
        return $this->hasOne(Booking::class)->where('status', 'active')->latestOfMany();
    }
}
