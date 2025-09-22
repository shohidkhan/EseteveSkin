<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubService extends Model
{
    protected $guarded = [];

    public function Service()
    {
        return $this->belongsTo(Service::class);
    }

    public function SubServiceDetails()
    {
        return $this->hasOne(SubServiceDetails::class);
    }

    public function serviceFaqs()
    {
        return $this->hasMany(ServiceFaq::class);
    }
}
