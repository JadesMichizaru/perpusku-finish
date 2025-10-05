<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdersItems extends Model
{
    protected $fillable = [
        'orders_id',
        'books_id',
        'qty'
    ];

    public function orders() {
        return $this->belongsTo(Orders::class, 'orders_id', 'id');
    }

    public function books() {
        return $this->belongsTo(Books::class, 'books_id', 'id');
    }
}
