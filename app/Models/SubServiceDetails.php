<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceDetails extends Model
{
     protected $guarded = [];

    public function SubService()
    {
        return $this->belongsTo(SubService::class);
    }
}
