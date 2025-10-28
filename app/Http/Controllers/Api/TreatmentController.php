<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Availability;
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
        $query = Treatment::with([
            'availabilities:id,treatment_id,date',
            'availabilities.timeSlots' => function($q) {
                $q->select('time_slots.id', 'time_slots.time')
                ->wherePivot('status', 'available')
                ->orderBy('availability_slots.created_at', 'desc');
            }
        ]);

        if($request->category_id){
            $query->where('category_id', $request->category_id);
        }

        $treatments = $query->get();

        if($treatments->isEmpty()){
            return $this->error('Treatments not found', 404);
        }

        $treatments->each(function ($treatment) {
            $treatment->availabilities->each(function ($availability) {
                $availability->timeSlots->transform(function ($slot) {
                    // Format the time as 12-hour format with AM/PM
                    $slot->time = date('h:i A', strtotime($slot->time));
                    return $slot;
                });
            });
        });
        return $this->success($treatments, 'Treatments Fetched Successfully', 200);
    }


    public function singleTreatment($id){
        $treatment = Treatment::with([
            'availabilities:id,treatment_id,date',
            'availabilities.timeSlots' => function($q) {
                $q->select('time_slots.id', 'time_slots.time')
                ->wherePivot('status', 'available')
                ->orderBy('availability_slots.created_at', 'desc');
            }
        ])->where('id', $id)->first();

        // if($request->category_id){
        //     $query->where('category_id', $request->category_id);
        // }



        if(!$treatment){
            return $this->error('Treatments not found', 404);
        }
            $treatment->availabilities->each(function ($availability) {
                $availability->timeSlots->transform(function ($slot) {
                    // Format the time as 12-hour format with AM/PM
                    $slot->time = date('h:i A', strtotime($slot->time));
                    return $slot;
                });
            });

        return $this->success($treatment, 'Treatments Fetched Successfully', 200);

    }



    public function availabilitySlot($treatment_id, $date){
        $availabilitySlots = Availability::with(['timeSlots'=>function($q) {
                $q->select('time_slots.id', 'time_slots.time')
                ->wherePivot('status', 'available')
                ->orderBy('availability_slots.created_at', 'desc');
            }
        ])->where('date', $date)->where('treatment_id', $treatment_id)->first();
        // return $availabilitySlots;
        if(!$availabilitySlots){
            return $this->error([],'Treatments not found', 404);
        }
        $availabilitySlots->timeSlots->transform(function ($slot) {
                    // Format the time as 12-hour format with AM/PM
                    $slot->time = date('h:i A', strtotime($slot->time));
                    return $slot;
        });

        if($availabilitySlots){
            return $this->success($availabilitySlots, 'Treatments Fetched Successfully', 200);
        }else{
            return $this->error([],'Treatments not found', 404);
        }
    }
}
