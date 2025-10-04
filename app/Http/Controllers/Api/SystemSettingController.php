<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use App\Models\SystemSetting;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $data = SystemSetting::first();

        if(!$data){
            return $this->error([], 'System Settings not found', 404);
        }

        return $this->success($data,'System Settings fetch Successful!',200);
    }

    public function socialMedia(){
        $data  = SocialMedia::all();

        if($data->isEmpty()){
            return $this->error([], 'Social Media not found', 404);
        }

        return $this->success($data,'Social Media fetch Successful!',200);
    }
}
