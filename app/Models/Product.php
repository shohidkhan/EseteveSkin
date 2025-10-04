<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $guarded = [];

    public function ProductBenefits()
    {
        return $this->hasMany(ProductBenefit::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'product_id');
    }
}
