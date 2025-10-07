<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubConditionTreatDetails extends Model
{
    protected $guarded = [];

    public function subConditionTreat()
    {
        return $this->belongsTo(SubConditionTreat::class,'sub_condition_treat_id');
    }
}
