<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $guarded  = [];

    public function timeSlots(){
        return $this->belongsToMany(TimeSlot::class, 'availability_slots', 'availability_id', 'time_slot_id')->withPivot('status')->withTimestamps();
    }


    public function treatment(){
        return $this->belongsTo(Treatment::class);
    }
}