<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $guarded = [];


    public function availabilities(){
        return $this->belongsToMany(Availability::class, 'availability_slots', 'time_slot_id', 'availability_id')->withPivot('status')->withTimestamps();
    }
}
