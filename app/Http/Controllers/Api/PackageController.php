<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    use ApiResponse;

    public function index(){
        $packages = Package::select('id','package_name','package_price','package_description')->get();

        if($packages->isEmpty()){
            return $this->error($packages, 'No Package Found', 404);
        }
        return $this->success($packages, 'Package List',200);
    }


    public function getDetails($id){
        $package = Package::find($id);
        if($package){
            return $this->success($package, 'Package Details',200);
        }
        return $this->error($package, 'No Package Found', 404);
    }
}