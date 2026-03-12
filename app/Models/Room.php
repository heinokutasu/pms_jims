<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['room_type_id', 'room_number', 'status', 'notes'];

    public function roomType()  { return $this->belongsTo(RoomType::class); }
    public function bookings()  { return $this->hasMany(Booking::class); }
    public function activeBooking() {
        return $this->hasOne(Booking::class)->where('status', 'active')->latestOfMany();
    }

    public function isAvailable(): bool   { return $this->status === 'available'; }
    public function isOccupied(): bool    { return $this->status === 'occupied'; }
    public function isMaintenance(): bool { return $this->status === 'maintenance'; }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'available'   => 'Available',
            'occupied'    => 'Occupied',
            'maintenance' => 'Maintenance',
            default       => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'available'   => 'green',
            'occupied'    => 'red',
            'maintenance' => 'yellow',
            default       => 'gray',
        };
    }
}
