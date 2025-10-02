<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConditionTreat extends Model
{
    protected $guarded = [];

    public function subConditionTreats()
    {
        return $this->hasMany(SubConditionTreat::class, 'condition_treat_id', 'id');
    }
}
