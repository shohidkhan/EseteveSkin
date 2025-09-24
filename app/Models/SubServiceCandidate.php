<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubServiceCandidate extends Model
{
    protected $fillable = ['sub_service_id', 'candidate_name'];

    public function subService()
    {
        return $this->belongsTo(SubService::class);
    }
}
