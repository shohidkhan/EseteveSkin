<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubConditionTreat extends Model
{
    protected $guarded = [];

    public function conditionTreat()
    {
        return $this->belongsTo(ConditionTreat::class);
    }

    public function subConditionTreatDetails()
    {
        return $this->hasOne(SubConditionTreatDetails::class,'sub_condition_treat_id');
    }
}