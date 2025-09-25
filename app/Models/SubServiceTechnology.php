<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceTechnology extends Model
{
    protected $fillable = [
        'sub_service_id',
        'technology_name',
        'technology_description',
    ];

    public function subService()
    {
        return $this->belongsTo(SubService::class);
    }
}
