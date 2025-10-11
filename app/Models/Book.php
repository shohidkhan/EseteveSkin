<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bookItems()
    {
        return $this->hasMany(BookItem::class,'book_id','id');
    }
}
