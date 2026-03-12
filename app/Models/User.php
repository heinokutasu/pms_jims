<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['password' => 'hashed'];

    // Helper methods for role checks
    public function isSuperAdmin(): bool { return $this->role === 'super_admin'; }
    public function isAdmin(): bool { return in_array($this->role, ['admin', 'super_admin']); }
    public function isFinance(): bool  { return $this->role === 'finance'; }

    public function bookings()   { return $this->hasMany(Booking::class); }
    public function payments()   { return $this->hasMany(Payment::class); }
    public function pettyCashes(){ return $this->hasMany(PettyCash::class, 'submitted_by'); }
}
