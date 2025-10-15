<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = [];

    public function treatment(){
        return $this->belongsTo(Treatment::class);
    }

    public function bookPackageItems(){
        return $this->hasMany(BookPackageItem::class);
    }

    protected $casts =[
        'package_price' => 'float',
    ];
}