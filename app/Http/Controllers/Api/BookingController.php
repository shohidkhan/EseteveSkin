<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    use ApiResponse;


    public function booking(Request $request){

        $validator  = Validator::make($request->all(), [
           ''
        ]);
    }
}