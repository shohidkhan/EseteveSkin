<?php

namespace App\Http\Controllers\Web\Backend\SubServiceDetails;

use App\Http\Controllers\Controller;
use App\Models\ServiceFaq;
use App\Models\SubService;
use App\Models\SubServiceDetails;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SubServiceDetailsController extends Controller
{
    public function index(Request $request){
         $data =SubService::with('service')->get();

        // return $data;
        if ($request->ajax()) {

           $data = SubService::with('service')->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('service_id', function ($data) {
                    return $data->service ? $data->service->title : 'N/A';
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert('.$data->id.')" type="checkbox" class="form-check-input" id="customSwitch'.$data->id.'" getAreaid="'.$data->id.'" name="status"';
                    if ($data->status == 'active') {
                        $status .= 'checked';
                    }
                    $status .= '><label for="customSwitch'.$data->id.'" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.subservice-details.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status','service_id'])
                ->make(true);
        }

        return view('backend.layouts.subservicedetails.index', compact('data'));
    }


    public function edit($id){
        $data = SubService::with('service')->find($id);
        // return $data;
        return view('backend.layouts.subservicedetails.edit', compact('data'));
    }

    // public function subserviceConfig($id){
    //     $data = SubService::with('service','serviceFaqs')->find($id);
    //     return $data;
    // }

    public function update(Request $request,$id){
        // return $request->all();
        $request->validate([
            'definition_title' => 'nullable|string|max:255',
            'definition_sub_title' => 'nullable|string|max:255',
            'definition_description' => 'nullable|string',
            'definition_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            //same for benefits
            'benefits_title' => 'nullable|string|max:255',
            'benefits_sub_title' => 'nullable|string|max:255',
            'benefits_description' => 'nullable|string',
            'benefits_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for candidate
            'candidate_title' => 'nullable|string|max:255',
            'candidate_sub_title' => 'nullable|string|max:255',
            'candidate_description' => 'nullable|string',
            'candidate_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for procedure
            'procedure_title' => 'nullable|string|max:255',
            'procedure_sub_title' => 'nullable|string|max:255',
            'procedure_description' => 'nullable|string',
            'procedure_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for result
            'result_title' => 'nullable|string|max:255',
            'result_sub_title' => 'nullable|string|max:255',
            'result_description' => 'nullable|string',
            'result_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for difference
            'difference_title' => 'nullable|string|max:255',
            'difference_sub_title' => 'nullable|string|max:255',
            'difference_description' => 'nullable|string',
            'difference_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for consultation
            'consultation_title' => 'nullable|string|max:255',
            'consultation_description' => 'nullable|string',
            'consultation_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for how_works
            'how_works_title' => 'nullable|string|max:255',
            'how_works_sub_title' => 'nullable|string|max:255',
            'how_works_description' => 'nullable|string',
            'how_works_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for recovery
            'recovery_title' => 'nullable|string|max:255',
            'recovery_sub_title' => 'nullable|string|max:255',
            'recovery_description' => 'nullable|string',
            'recovery_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for choose
            'choose_title' => 'nullable|string|max:255',
            'choose_sub_title' => 'nullable|string|max:255',
            'choose_description' => 'nullable|string',
            'choose_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for treatment
            'treatment_title' => 'nullable|string|max:255',
            'treatment_sub_title' => 'nullable|string|max:255',
            'treatment_description' => 'nullable|string',
            'treatment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for technology
            'technology_title' => 'nullable|string|max:255',
            'technology_sub_title' => 'nullable|string|max:255',
            'technology_description' => 'nullable|string',
            'technology_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for option
            'option_title' => 'nullable|string|max:255',
            'option_sub_title' => 'nullable|string|max:255',
            'option_description' => 'nullable|string',
            'option_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for after_before
            'after_before_title' => 'nullable|string|max:255',
            'after_before_sub_title' => 'nullable|string|max:255',
            'after_before_description' => 'nullable|string',
            'after_before_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for faq
            'question' => 'nullable|array',
            'answer' => 'nullable|array',

            //same for process
            'process_title' => 'nullable|string|max:255',
            'process_sub_title' => 'nullable|string|max:255',
            'process_description' => 'nullable|string',
            'process_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            //same for versa
            'versa_title' => 'nullable|string|max:255',
            'versa_sub_title' => 'nullable|string|max:255',
            'versa_description' => 'nullable|string',
            'versa_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',


        ]);

        $subService =  SubService::find($id);

        // $imageName = null;

        // if($request->hasFile('banner_image')){
        //     if ($subService->banner_image) {
        //         $previousImagePath = public_path($subService->banner_image);
        //         if (file_exists($previousImagePath)) {
        //             unlink($previousImagePath);
        //         }
        //         $imageName = uploadImage($request->file('banner_image'), 'subservice');
        //     }else{
        //         $imageName = uploadImage($request->file('banner_image'), 'subservice');
        //     }
        // }else {
        //     $imageName = $subService->banner_image; // Keep the old image if no new image is uploaded
        // }


        $subServiceId=SubServiceDetails::updateOrCreate(
            ['sub_service_id' => $id],
            [

                'definition_title' => $request->definition_title ?? null,
                'definition_sub_title' => $request->definition_sub_title ?? null,
                'definition_description' => $request->definition_description ?? null,
                'definition_image' => $request->hasFile('definition_image') ? uploadImage($request->file('definition_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->definition_image ?? null),

                'benefits_title' => $request->benefits_title ?? null,
                'benefits_sub_title' => $request->benefits_sub_title ?? null,
                'benefits_description' => $request->benefits_description ?? null,
                'benefits_image' => $request->hasFile('benefits_image') ? uploadImage($request->file('benefits_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->benefits_image ?? null),

                'candidate_title' => $request->candidate_title ?? null,
                'candidate_sub_title' => $request->candidate_sub_title ?? null,
                'candidate_description' => $request->candidate_description ?? null,
                'candidate_image' => $request->hasFile('candidate_image') ? uploadImage($request->file('candidate_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->candidate_image ?? null),

                'procedure_title' => $request->procedure_title ?? null,
                'procedure_sub_title' => $request->procedure_sub_title ?? null,
                'procedure_description' => $request->procedure_description ?? null,
                'procedure_image' => $request->hasFile('procedure_image') ? uploadImage($request->file('procedure_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->procedure_image ?? null),

                'result_title' => $request->result_title ?? null,
                'result_sub_title' => $request->result_sub_title ?? null,
                'result_description' => $request->result_description ?? null,
                'result_image' => $request->hasFile('result_image') ? uploadImage($request->file('result_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->result_image ?? null),

                'difference_title' => $request->difference_title ?? null,
                'difference_sub_title' => $request->difference_sub_title ?? null,
                'difference_description' => $request->difference_description ?? null,
                'difference_image' => $request->hasFile('difference_image') ? uploadImage($request->file('difference_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->difference_image ?? null),

                'consultation_title' => $request->consultation_title ?? null,
                'consultation_sub_title' => $request->consultation_sub_title ?? null,
                'consultation_description' => $request->consultation_description ?? null,
                'consultation_image' => $request->hasFile('consultation_image') ? uploadImage($request->file('consultation_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->consultation_image ?? null),

                // 'how_works_title' => $request->how_works_title ?? null,
                // 'how_works_sub_title' => $request->how_works_sub_title ?? null,
                // 'how_works_description' => $request->how_works_description ?? null,
                // 'how_works_image' => $request->hasFile('how_works_image') ? uploadImage($request->file('how_works_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->how_works_image ?? null),

                'recovery_title' => $request->recovery_title ?? null,
                'recovery_sub_title' => $request->recovery_sub_title ?? null,
                'recovery_description' => $request->recovery_description ?? null,
                'recovery_image' => $request->hasFile('recovery_image') ? uploadImage($request->file('recovery_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->recovery_image ?? null),

                'choose_title' => $request->choose_title ?? null,
                'choose_sub_title' => $request->choose_sub_title ?? null,
                'choose_description' => $request->choose_description ?? null,
                'choose_image' => $request->hasFile('choose_image') ? uploadImage($request->file('choose_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->choose_image ?? null),

                'treatment_title' => $request->treatment_title ?? null,
                'treatment_sub_title' => $request->treatment_sub_title ?? null,
                'treatment_description' => $request->treatment_description ?? null,
                'treatment_image' => $request->hasFile('treatment_image') ? uploadImage($request->file('treatment_image'), 'subservice') : (SubServiceDetails:: where('sub_service_id', $id)->first()->treatment_image ?? null),

                'technology_title' => $request->technology_title ?? null,
                'technology_sub_title' => $request->technology_sub_title ?? null,
                'technology_description' => $request->technology_description ?? null,
                'technology_image' => $request->hasFile('technology_image') ? uploadImage($request->file('technology_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->technology_image ?? null),

                'option_title' => $request->option_title ?? null,
                'option_sub_title' => $request->option_sub_title ?? null,
                'option_description' => $request->option_description ?? null,
                'option_image' => $request->hasFile('option_image') ? uploadImage($request->file('option_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->option_image ?? null),

                'after_before_title' => $request->after_before_title ?? null,
                'after_before_sub_title' => $request->after_before_sub_title ?? null,
                'after_before_description' => $request->after_before_description ?? null,
                'after_before_image' => $request->hasFile('after_before_image') ? uploadImage($request->file('after_before_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->after_before_image ?? null),

                // 'process_title' => $request->process_title ?? null,
                // 'process_sub_title' => $request->process_sub_title ?? null,
                // 'process_description' => $request->process_description ?? null,
                // 'process_image' => $request->hasFile('process_image') ? uploadImage($request->file('process_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->process_image ?? null),

                'versa_title' => $request->versa_title ?? null,
                'versa_sub_title' => $request->versa_sub_title ?? null,
                'versa_description' => $request->versa_description ?? null,
                'versa_image' => $request->hasFile('versa_image') ? uploadImage($request->file('versa_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->versa_image ?? null),
            ]
        );
        $questions = collect($request->question);
        $answers   = $request->answer;

        if ($questions->isNotEmpty()) {
            foreach ($questions as $index => $question) {
                // Skip if question or answer is empty
                if (empty($question) && empty($answers[$index])) {
                    continue;
                }

                ServiceFaq::create([
                    'sub_service_id' => $id,
                    'question'       => $question,
                    'answer'         => $answers[$index] ?? null,
                ]);
            }
        }


        return redirect()->back()->with('t-success', 'Sub Service  updated successfully.');
    }

    public function editServiceFaq($id){
        // echo "hello";

        $data = ServiceFaq::find($id);
        // dd( $data);
        return view('backend.layouts.subservicedetails.editServiceFaq', compact('data'));
    }

    public function updateServiceFaq(Request $request, $id){
        // return $request->all();
        $request->validate([
            'question' => 'nullable|string|max:255',
            'answer' => 'nullable|string',
        ]);

        $serviceFaq = ServiceFaq::find($id);


        $serviceFaq->update([
            'question' => $request->question,
            'answer' => $request->answer,
        ]);

        return redirect()->route('admin.subservice-details.edit', $serviceFaq->sub_service_id)->with('t-success', 'Service FAQ updated successfully.');
    }

    public function deleteServiceFaq($id){
        $serviceFaq = ServiceFaq::find($id);

        if (!$serviceFaq) {
            return redirect()->back()->with('t-error', 'Service FAQ not found.');
        }

        $subServiceId = $serviceFaq->sub_service_id; // Store sub_service_id before deletion
        $serviceFaq->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service FAQ deleted successfully.');
    }
}
