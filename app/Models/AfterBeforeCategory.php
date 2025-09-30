<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AfterBeforeCategory extends Model
{
    protected $guarded = [];

    public function Galleries()
    {
        return $this->hasMany(AfterBeforeGallery::class);
    }
}
