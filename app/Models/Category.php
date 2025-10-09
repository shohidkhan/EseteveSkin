<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];


    public function treatments()
    {
        return $this->hasMany(Treatment::class,'category_id');
    }
}
