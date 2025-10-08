<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];

    // =============== Scope ====================//

    public function scopeStatus()
    {
        $today = Carbon::now();
        return Carbon::parse($this->expires_at)->isPast()
        ? "<span class='badge badge-danger'>Expired</span>"
        : "<span class='badge badge-success'>Active</span>";
    }

    public function scopeType()
    {
        return $this->type == 'fixed' ? "<span class ='badge badge-success'>Fixed</span>" : "<span class ='badge badge-info'>Percentage</span>";
    }
}