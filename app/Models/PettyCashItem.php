<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PettyCashItem extends Model
{
    protected $fillable = ['petty_cash_id', 'description', 'amount'];
    protected $casts    = ['amount' => 'decimal:2'];

    public function pettyCash() { return $this->belongsTo(PettyCash::class); }
}
