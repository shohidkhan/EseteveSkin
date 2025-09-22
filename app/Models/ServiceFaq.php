<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceFaq extends Model
{
    protected $guarded = [];

    public function subService()
    {
        return $this->belongsTo(SubService::class);
    }
}
