<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'room_id', 'guest_id', 'user_id',
        'check_in', 'check_out', 'duration_type', 'duration_value',
        'total_price', 'discount_type', 'discount_value', 'discount_amount',
        'status', 'notes',
        'cancellation_reason', 'refund_amount', 'cancelled_at', 'cancelled_by',
    ];

    protected $casts = [
        'check_in'        => 'date',
        'check_out'       => 'date',
        'total_price'     => 'decimal:2',
        'discount_value'  => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'refund_amount'   => 'decimal:2',
        'cancelled_at'    => 'datetime',
    ];

    public function room()     { return $this->belongsTo(Room::class); }
    public function guest()    { return $this->belongsTo(Guest::class); }
    public function user()     { return $this->belongsTo(User::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function cancelledBy() { return $this->belongsTo(User::class, 'cancelled_by'); }

    public function getTotalPaidAttribute(): float
    {
        return (float)$this->payments()->sum('amount');
    }

    public function getFinalPriceAttribute(): float
    {
        return max(0, (float)$this->total_price - (float)$this->discount_amount);
    }

    public function getRemainingAttribute(): float
    {
        return max(0, $this->final_price - $this->total_paid);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return $this->remaining <= 0;
    }

    public function getDiscountLabelAttribute(): string
    {
        return match($this->discount_type) {
            'percentage' => $this->discount_value . '%',
            'fixed'      => 'Rp ' . number_format($this->discount_amount, 0, ',', '.'),
            default      => 'No discount',
        };
    }

    public function getDurationLabelAttribute(): string
    {
        return match($this->duration_type) {
            'daily'   => $this->duration_value . 'D',
            'weekly'  => $this->duration_value . 'W',
            'monthly' => $this->duration_value . 'M',
            default   => '-',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'active'    => 'Active',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default     => $this->status,
        };
    }
}
