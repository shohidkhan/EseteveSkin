<?php

namespace App\Http\Controllers\Api\ConditionTreat;

use App\Http\Controllers\Controller;
use App\Models\ConditionTreat;
use App\Models\Faq;
use App\Models\SubConditionTreat;
use App\Traits\ApiResponse;

class ConditionTreatController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $conditionTreats = ConditionTreat::select('condition_treat_name', 'id')->with('subConditionTreats:id,condition_treat_id,name,slug')->get();

        if ($conditionTreats->isEmpty()) {
            return $this->error([], 'No Data Found', 404);
        }

        return $this->success($conditionTreats, 'Data Fetched Successfully', 200);
    }

    public function getSubConditionTreats($slug)
    {
        // dd($slug);
        $subConditionTreats = SubConditionTreat::select('id', 'banner_text', 'banner_image', 'description', 'name', 'title')->with('subConditionTreatDetails')->where('slug', $slug)->first();

        if(!$subConditionTreats){
            return $this->error([],'No Data Found', 404);
        }
        $faqs = Faq::all();
        $data = [
            'faqs' => $faqs,
            'subConditionTreats' => $subConditionTreats,
        ];

        return $this->success($data, 'Data Fetched Successfully', 200);
    }
}
