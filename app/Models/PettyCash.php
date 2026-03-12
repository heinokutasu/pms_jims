<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PettyCash extends Model
{
    protected $fillable = [
        'submitted_by', 'approved_by', 'title',
        'total_amount', 'status', 'rejection_reason', 'approved_at',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function submitter()  { return $this->belongsTo(User::class, 'submitted_by'); }
    public function approver()   { return $this->belongsTo(User::class, 'approved_by'); }
    public function items()      { return $this->hasMany(PettyCashItem::class); }

    public function isPending():  bool { return $this->status === 'pending'; }
    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'Waiting for Approval',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default    => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'  => 'amber',
            'approved' => 'green',
            'rejected' => 'red',
            default    => 'gray',
        };
    }

    public function recalculateTotal(): void
    {
        $this->total_amount = $this->items()->sum('amount');
        $this->save();
    }
}
