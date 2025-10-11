<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Treatment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    use ApiResponse;

    public function index(){
        $categories = Category::all();

        if($categories->isEmpty()){
            return $this->error('Categories not found', 404);
        }

        return $this->success($categories, 'Categories Fetched Successfully', 200);
    }

    public function treatments(Request $request){
        $query = Treatment::query();

        if($request->category_id){
            $query->where('category_id', $request->category_id);
        }

        $treatments = $query->get();

        if($treatments->isEmpty()){
            return $this->error('Treatments not found', 404);
        }

        return $this->success($treatments, 'Treatments Fetched Successfully', 200);
    }
}
