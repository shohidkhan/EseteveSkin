<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function packages()
    {
        return $this->hasMany(Package::class, 'treatment_id');
    }

    public function bookItems()
    {
        return $this->hasMany(BookItem::class, 'treatment_id');
    }

    public function availabilities()
    {
        return $this->hasMany(Availability::class, 'treatment_id');
    }
}
