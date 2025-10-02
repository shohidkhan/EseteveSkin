<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceTestimonial extends Model
{
    protected $fillable = [
        'sub_service_id',
        'customer_name',
        'service_name',
        'testimonial',
    ];

    public function subService()
    {
        return $this->belongsTo(SubService::class, 'sub_service_id');
    }
}
