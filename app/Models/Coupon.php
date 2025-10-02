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

        if (Carbon::parse($this->expires_at)->format('d-m-Y H:i A') < Carbon::parse($today)->format('d-m-Y H:i A')) {
            return "<span class='badge badge-danger'>Expired</span>";
        } elseif (Carbon::parse($this->starts_at)->format('d-m-Y H:i A') >= Carbon::parse($today)->format('d-m-Y H:i A')) {
            return "<span class='badge badge-info'>Upcoming</span>";
        } else {
            return "<span class='badge badge-success'>Active</span>";
        }
    }

    public function scopeType()
    {
        return $this->type == 'fixed' ? "<span class ='badge badge-success'>Fixed</span>" : "<span class ='badge badge-info'>Percentage</span>";
    }
}
