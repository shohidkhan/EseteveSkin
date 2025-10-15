<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookPackageItem extends Model
{
    protected $guarded = [];

    public function bookPackage(){
        return $this->belongsTo(BookPackage::class,'book_package_id','id');
    }

    public function package(){
        return $this->belongsTo(Package::class,'package_id','id');
    }
}