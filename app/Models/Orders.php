<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'order_date',
        'status',
        'return_date'
    ];

    protected $casts = [
        'order_date' => 'date',
        'return_date' => 'date'
    ];

    public function ordersItems() {
        return $this->hasMany(OrdersItems::class, 'orders_id', 'id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function books() {
        return $this->belongsTo(Books::class, 'book_id', 'id');
    }

    public function fines()
    {
        return $this->hasOne(Fines::class, 'orders_id', 'id');
    }

}
