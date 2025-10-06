<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceProcedure extends Model
{
    protected $fillable = ['sub_service_id', 'procedure_name','procedure_description'];

    public function subService()
    {
        return $this->belongsTo(SubService::class, 'sub_service_id');
    }
}