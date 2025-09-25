<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceTreatment extends Model
{
    protected $fillable = ['sub_service_id', 'treatment_name'];

    public function subService()
    {
        return $this->belongsTo(SubService::class);
    }
}
