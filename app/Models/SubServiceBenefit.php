<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceBenefit extends Model
{
    protected $fillable = [
        'sub_service_id',
        'benefit_title',
        'benefit_sub_title',
        'benefit_description',
        'benefit_icon',
    ];

    public function subService()
    {
        return $this->belongsTo(SubService::class);
    }
}
