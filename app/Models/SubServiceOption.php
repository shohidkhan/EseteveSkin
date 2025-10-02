<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceOption extends Model
{
    protected $guarded = [];

    protected $table = 'sub_service_options';

    public function subservice()
    {
        return $this->belongsTo(SubService::class, 'sub_service_id', 'id');
    }
}
