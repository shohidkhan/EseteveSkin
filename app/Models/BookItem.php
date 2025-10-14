<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookItem extends Model
{
    protected $guarded = [];

    public function book()
    {
        return $this->belongsTo(Book::class,'book_id','id');
    }

    public function treatment()
    {
        return $this->belongsTo(Treatment::class,'treatment_id','id');
    }

    public function availability()
    {
        return $this->belongsTo(Availability::class,'availability_id','id');
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class,'time_slot_id','id');
    }
}