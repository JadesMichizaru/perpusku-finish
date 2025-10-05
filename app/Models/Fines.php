<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fines extends Model
{
    protected $fillable = [
        'orders_id',
        'amount',
        'paid_at'
    ];

    protected $casts = [
        'paid_at' => 'date',
    ];

    public function orders() {
        return $this->belongsTo(Orders::class, 'orders_id', 'id');
    }
}
