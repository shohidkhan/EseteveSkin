<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use ApiResponse;

    public function index(){
        $products  = Product::all();

        if($products->isEmpty()) {
            return $this->error([],'No products found', 404);
        }
        return $this->success($products, 'Products retrieved successfully',200);
    }
}
