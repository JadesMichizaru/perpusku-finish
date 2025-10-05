<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'publisher',
        'title',
        'cover',
        'description',
        'author',
        'published_date'
    ];

    protected $casts = [
        'published_date' => 'date'
    ];

    public function users(){ 
        return $this->belongsTo(User::class,'user_id');
    }

    public function categories() {
        return $this->belongsTo(Categories::class,'category_id', 'id');
    }
}
