<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceResult extends Model
{
    protected $fillable = [
        'sub_service_id',
        'result_name',
        'result_description',
    ];



    public function subService()
    {
        return $this->belongsTo(SubService::class, 'sub_service_id');
    }
}
