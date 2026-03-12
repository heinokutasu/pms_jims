<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = ['name', 'description', 'price_daily', 'price_weekly', 'price_monthly'];

    public function rooms() { return $this->hasMany(Room::class); }

    public function getPriceFor(string $type): float
    {
        return match($type) {
            'daily'   => (float)$this->price_daily,
            'weekly'  => (float)$this->price_weekly,
            'monthly' => (float)$this->price_monthly,
            default   => (float)$this->price_monthly,
        };
    }
}
