<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'sub_total_amount' => 'float',
        'total_amount' => 'float',
        'discount_amount' => 'float',
    ];


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }



}
