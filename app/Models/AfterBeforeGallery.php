<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AfterBeforeGallery extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(AfterBeforeCategory::class, 'after_before_category_id');
    }
}
