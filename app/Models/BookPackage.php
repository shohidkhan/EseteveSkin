<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookPackage extends Model
{
    protected $guarded = [];


    public function user(){
        return $this->belongsTo(User::class);
    }

    public function bookPackageItems(){
        return $this->hasMany(BookPackageItem::class);
    }

}