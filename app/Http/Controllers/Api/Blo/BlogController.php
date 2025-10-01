<?php

namespace App\Http\Controllers\Api\Blo;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $blog = Blog::select('id','title','image')->get();
        return $this->success($blog, 'Blog fetch Successful!', 200);
    }

    public function getBlogDetails($id){
        $blog = Blog::with('category')->find($id);
        return $this->success($blog, 'Blog fetch Successful!', 200);
    }
}