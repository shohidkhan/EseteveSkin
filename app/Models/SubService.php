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

    public function subServiceOptions()
    {
        return $this->hasMany(SubServiceOption::class, 'sub_service_id', 'id');
    }

    public function subServiceTestimonials()
    {
        return $this->hasMany(SubServiceTestimonial::class, 'sub_service_id', 'id');
    }

    public function subServiceTreatments()
    {
        return $this->hasMany(SubServiceTreatment::class, 'sub_service_id', 'id');
    }

    public function subServiceTechnologies()
    {
        return $this->hasMany(SubServiceTechnology::class, 'sub_service_id', 'id');
    }

    public function subServiceTypes()
    {
        return $this->hasMany(SubServiceType::class, 'sub_service_id', 'id');
    }
}
