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

    public function subServiceBenefits()
    {
        return $this->hasMany(SubServiceBenefit::class);
    }

    public function subServiceCandidates()
    {
        return $this->hasMany(SubServiceCandidate::class);
    }


    public function subServiceProcedures()
    {
        return $this->hasMany(SubServiceProcedure::class);
    }

    public function subServiceResults()
    {
        return $this->hasMany(SubServiceResult::class);
    }
}
