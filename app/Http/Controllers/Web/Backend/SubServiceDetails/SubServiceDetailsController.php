<?php

namespace App\Http\Controllers\Web\Backend\SubServiceDetails;

use App\Http\Controllers\Controller;
use App\Models\ServiceFaq;
use App\Models\SubService;
use App\Models\SubServiceBenefit;
use App\Models\SubServiceCandidate;
use App\Models\SubServiceDetails;
use App\Models\SubServiceOption;
use App\Models\SubServiceProcedure;
use App\Models\SubServiceResult;
use App\Models\SubServiceTechnology;
use App\Models\SubServiceTestimonial;
use App\Models\SubServiceTreatment;
use App\Models\SubServiceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SubServiceDetailsController extends Controller
{
    public function index(Request $request)
    {
        $data = SubService::with('service')->get();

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
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status', 'service_id'])
                ->make(true);
        }

        return view('backend.layouts.subservicedetails.index', compact('data'));
    }

    public function edit($id)
    {
        $data = SubService::with('service', 'subServiceOptions')->find($id);

        // return $data;
        return view('backend.layouts.subservicedetails.edit', compact('data'));
    }

    public function editBenefit($id)
    {
        $data = SubServiceBenefit::find($id);

        return view('backend.layouts.subservicedetails.edit_benefit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'definition_title' => 'nullable|string|max:255',
            'definition_sub_title' => 'nullable|string|max:255',
            'definition_description' => 'nullable|string',
            'definition_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for benefits
            'benefits_title' => 'nullable|string|max:255',
            'benefits_sub_title' => 'nullable|string|max:255',
            'benefits_description' => 'nullable|string',
            'benefits_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for candidate
            'candidate_title' => 'nullable|string|max:255',
            'candidate_sub_title' => 'nullable|string|max:255',
            'candidate_description' => 'nullable|string',
            'candidate_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for procedure
            'procedure_title' => 'nullable|string|max:255',
            'procedure_sub_title' => 'nullable|string|max:255',
            'procedure_description' => 'nullable|string',
            'procedure_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for result
            'result_title' => 'nullable|string|max:255',
            'result_sub_title' => 'nullable|string|max:255',
            'result_description' => 'nullable|string',
            'result_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'result_name' => 'nullable|array',
            'result_name.*' => 'nullable|string|max:255',
            'result_descriptions' => 'nullable|array',
            'result_descriptions.*' => 'nullable|string',
            // same for difference
            'difference_title' => 'nullable|string|max:255',
            'difference_sub_title' => 'nullable|string|max:255',
            'difference_description' => 'nullable|string',
            'difference_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for consultation
            'consultation_title' => 'nullable|string|max:255',
            'consultation_description' => 'nullable|string',
            'consultation_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for how_works
            'how_works_title' => 'nullable|string|max:255',
            'how_works_sub_title' => 'nullable|string|max:255',
            'how_works_description' => 'nullable|string',
            'how_works_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for recovery
            'recovery_title' => 'nullable|string|max:255',
            'recovery_sub_title' => 'nullable|string|max:255',
            'recovery_description' => 'nullable|string',
            'recovery_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for choose
            'choose_title' => 'nullable|string|max:255',
            'choose_sub_title' => 'nullable|string|max:255',
            'choose_description' => 'nullable|string',
            'choose_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for treatment
            'treatment_title' => 'nullable|string|max:255',
            'treatment_sub_title' => 'nullable|string|max:255',
            'treatment_description' => 'nullable|string',
            'treatment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for technology
            'technology_title' => 'nullable|string|max:255',
            'technology_sub_title' => 'nullable|string|max:255',
            'technology_description' => 'nullable|string',
            'technology_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for option
            'option_title' => 'nullable|string|max:255',
            'option_sub_title' => 'nullable|string|max:255',
            'option_description' => 'nullable|string',
            'option_names' => 'nullable|array',
            'option_names.*' => 'nullable|string|max:255',
            'option_descriptions' => 'nullable|array',
            'option_descriptions.*' => 'nullable|string',

            // same for after_before
            'after_before_title' => 'nullable|string|max:255',
            'after_before_sub_title' => 'nullable|string|max:255',
            'after_before_image_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'after_before_image_2`' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'after_before_image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for faq
            'question' => 'nullable|array',
            'answer' => 'nullable|array',

            // same for process
            'process_title' => 'nullable|string|max:255',
            'process_sub_title' => 'nullable|string|max:255',
            'process_description' => 'nullable|string',
            'process_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            // same for versa
            'versa_title' => 'nullable|string|max:255',
            'versa_sub_title' => 'nullable|string|max:255',
            'versa_description' => 'nullable|string',

            // same for benefit
            'benefit_image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'benefit_title.*' => 'nullable|string|max:255',
            'benefit_sub_title.*' => 'nullable|string|max:255',
            'benefit_description.*' => 'nullable|string',

            // same for candidate
            'candidate_name' => 'nullable|array',
            'candidate_name.*' => 'nullable|string|max:255',

            'customer_names' => 'nullable|array',
            'customer_names.*' => 'nullable|string|max:255',
            'service_names' => 'nullable|array',
            'service_names.*' => 'nullable|string|max:255',
            'testimonials' => 'nullable|array',
            'testimonials.*' => 'nullable|string|max:255',

            'treatment_names' => 'nullable|array',
            'treatment_names.*' => 'nullable|string|max:255',
            'treatment_name' => 'nullable|string|max:255',

            'technology_names' => 'nullable|array',
            'technology_names.*' => 'nullable|string|max:255',
            'technology_descriptions' => 'nullable|array',
            'technology_descriptions.*' => 'nullable|string|max:255',


            'type_titles' => 'nullable|array',
            'type_titles.*' => 'nullable|string|max:255',
            'type_descriptions' => 'nullable|array',
            'type_descriptions.*' => 'nullable|string|max:255',

        ]);

        DB::beginTransaction();
        try {
            $subService = SubService::find($id);
            // return $subService;
            // $options =  SubServiceOption::where('sub_service_id',$id)->get();
            // return $options;
            $after_before_image_name_1 = null;
            // after before image 1
            if ($request->hasFile('after_before_image_1')) {
                if (! $subService->SubServiceDetails) {
                    $after_before_image_name_1 = uploadImage($request->file('after_before_image_1'), 'subservice');
                } else {
                    if ($subService->SubServiceDetails->after_before_image_1) {
                        // return "exists";
                        $previousImagePath = public_path($subService->SubServiceDetails->after_before_image_1);
                        if (file_exists($previousImagePath)) {
                            unlink($previousImagePath);
                        }
                        $after_before_image_name_1 = uploadImage($request->file('after_before_image_1'), 'subservice');
                    } else {
                        // return "not exists";
                        $after_before_image_name_1 = uploadImage($request->file('after_before_image_1'), 'subservice');
                    }
                }
            } else {
                if ($subService->SubServiceDetails) {
                    $after_before_image_name_1 = $subService->SubServiceDetails->after_before_image_1;
                } else {
                    $after_before_image_name_1 = null;
                }
            }

            // after before image 2
            $after_before_image_name_2 = null;
            if ($request->hasFile('after_before_image_2')) {
                if (! $subService->SubServiceDetails) {
                    $after_before_image_name_2 = uploadImage($request->file('after_before_image_2'), 'subservice');
                } else {
                    if ($subService->SubServiceDetails->after_before_image_2) {
                        $previousImagePath = public_path($subService->SubServiceDetails->after_before_image_2);
                        if (file_exists($previousImagePath)) {
                            unlink($previousImagePath);
                        }
                        $after_before_image_name_2 = uploadImage($request->file('after_before_image_2'), 'subservice');
                    } else {
                        $after_before_image_name_2 = uploadImage($request->file('after_before_image_2'), 'subservice');
                    }
                }
            } else {
                if ($subService->SubServiceDetails) {
                    $after_before_image_name_2 = $subService->SubServiceDetails->after_before_image_2;
                } else {
                    $after_before_image_name_2 = null;
                }
            }

            // after before image 3
            $after_before_image_name_3 = null;
            if ($request->hasFile('after_before_image_3')) {
                if (! $subService->SubServiceDetails) {

                } else {
                    if ($subService->SubServiceDetails->after_before_image_3) {
                        $previousImagePath = public_path($subService->SubServiceDetails->after_before_image_3);
                        if (file_exists($previousImagePath)) {
                            unlink($previousImagePath);
                        }
                        $after_before_image_name_3 = uploadImage($request->file('after_before_image_3'), 'subservice');
                    } else {
                        $after_before_image_name_3 = uploadImage($request->file('after_before_image_3'), 'subservice');
                    }
                }
            } else {
                if ($subService->SubServiceDetails) {
                    $after_before_image_name_3 = $subService->SubServiceDetails->after_before_image_3;
                } else {
                    $after_before_image_name_3 = null;
                }
            }

            $subServiceId = SubServiceDetails::updateOrCreate(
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

                    'how_works_title' => $request->how_works_title ?? null,
                    'how_works_sub_title' => $request->how_works_sub_title ?? null,
                    'how_works_description' => $request->how_works_description ?? null,
                    'how_works_image' => $request->hasFile('how_works_image') ? uploadImage($request->file('how_works_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->how_works_image ?? null),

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
                    'treatment_image' => $request->hasFile('treatment_image') ? uploadImage($request->file('treatment_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->treatment_image ?? null),

                    'technology_title' => $request->technology_title ?? null,
                    'technology_sub_title' => $request->technology_sub_title ?? null,
                    'technology_description' => $request->technology_description ?? null,
                    'technology_image' => $request->hasFile('technology_image') ? uploadImage($request->file('technology_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->technology_image ?? null),

                    'option_title' => $request->option_title ?? null,
                    'option_sub_title' => $request->option_sub_title ?? null,
                    'option_description' => $request->option_description ?? null,

                    'after_before_title' => $request->after_before_title ?? null,
                    'after_before_sub_title' => $request->after_before_sub_title ?? null,
                    'after_before_image_1' => $after_before_image_name_1,
                    'after_before_image_2' => $after_before_image_name_2,
                    'after_before_image_3' => $after_before_image_name_3,

                    'process_title' => $request->process_title ?? null,
                    'process_sub_title' => $request->process_sub_title ?? null,
                    'process_description' => $request->process_description ?? null,
                    'process_image' => $request->hasFile('process_image') ? uploadImage($request->file('process_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->process_image ?? null),

                    'testimonial_sub_title' => $request->testimonial_sub_title ?? null,
                    'testimonial_title' => $request->testimonial_title ?? null,

                    'versa_title' => $request->versa_title ?? null,
                    'versa_sub_title' => $request->versa_sub_title ?? null,
                    'versa_description' => $request->versa_description ?? null,


                     'others_title'=> $request->others_title ?? null,
                     'others_sub_title'=> $request->others_sub_title ?? null,
                     'others_description'=> $request->others_description ?? null,
                     'others_image'=> $request->hasFile('others_image') ? uploadImage($request->file('others_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->others_image ?? null),

                     'others2_title'=> $request->others2_title ?? null,
                     'others2_sub_title'=> $request->others2_sub_title ?? null,
                     'others2_description'=> $request->others2_description ?? null,
                     'others2_image'=> $request->hasFile('others2_image') ? uploadImage($request->file('others2_image'), 'subservice') : (SubServiceDetails::where('sub_service_id', $id)->first()->others2_image ?? null),
            ]);

            // FAQ Section
            $questions = collect($request->question);
            $answers = $request->answer;

            if ($questions->isNotEmpty()) {
                foreach ($questions as $index => $question) {
                    // Skip if question or answer is empty
                    if (empty($question) && empty($answers[$index])) {
                        continue;
                    }

                    ServiceFaq::create([
                        'sub_service_id' => $id,
                        'question' => $question,
                        'answer' => $answers[$index] ?? null,
                    ]);
                }
            }

            //type Section
            $titles = collect($request->type_titles);
            $descriptions = $request->type_descriptions;

            if ($titles->isNotEmpty()) {
                foreach ($titles as $index => $type) {
                    // Skip if question or answer is empty
                    if (empty($type) && empty($descriptions[$index])) {
                        continue;
                    }

                    SubServiceType::create([
                        'sub_service_id' => $id,
                        'type_title' => $type,
                        'type_description' => $descriptions[$index] ?? null,
                    ]);
                }
            }

            // Benefit Section
            $benefit_titles = collect($request->benefit_title);
            $benefit_sub_titles = collect($request->benefit_sub_title);
            $benefit_descriptions = collect($request->benefit_descriptions);
            $benefit_images = $request->file('benefit_image', []); // safe array

            if ($benefit_titles->isNotEmpty()) {
                foreach ($benefit_titles as $index => $benefit) {
                    // Skip if everything is empty
                    if (
                        empty($benefit_titles[$index]) &&
                        empty($benefit_sub_titles[$index]) &&
                        empty($benefit) &&
                        ! isset($benefit_images[$index])
                    ) {
                        continue;
                    }

                    $imageName = null;
                    if (isset($benefit_images[$index]) && $benefit_images[$index]->isValid()) {
                        $imageName = uploadImage($benefit_images[$index], 'subservice');
                    }
                    // dd($imageName);
                    SubServiceBenefit::create([
                        'sub_service_id' => $id,
                        'benefit_title' => $benefit_titles[$index] ?? null,
                        'benefit_sub_title' => $benefit_sub_titles[$index] ?? null,
                        'benefit_description' => $benefit_descriptions[$index] ?? null,
                        'benefit_icon' => $imageName,
                    ]);
                }
            }

            // Candidate Section
            $candidate_names = collect($request->candidate_name);
            if ($candidate_names->isNotEmpty()) {
                foreach ($candidate_names as $index => $candidate_name) {
                    SubServiceCandidate::create([
                        'sub_service_id' => $id,
                        'candidate_name' => $candidate_name,
                    ]);
                }
            }

            // Procedure Section
            $procedure_names = collect($request->procedure_name);
            $procedure_description = collect($request->procedure_description);
            if ($procedure_names->isNotEmpty()) {
                foreach ($procedure_names as $index => $procedure_name) {
                    SubServiceProcedure::create([
                        'sub_service_id' => $id,
                        'procedure_description' => $procedure_description,
                    ]);
                }
            }

            // Result Section
            $result_names = collect($request->result_name);
            $result_descriptions = collect($request->result_descriptions);
            if ($result_names->isNotEmpty()) {
                foreach ($result_names as $index => $result_name) {
                    // dd($result_descriptions[$index]);
                    SubServiceResult::create([
                        'sub_service_id' => $id,
                        'result_name' => $result_name,
                        'result_description' => $result_descriptions[$index] ?? null,
                    ]);
                }
            }

            // Option Section
            $option_names = collect($request->option_names);
            $option_descriptions = collect($request->option_descriptions);
            if ($option_names->isNotEmpty()) {
                foreach ($option_names as $index => $option_name) {
                    SubServiceOption::create([
                        'sub_service_id' => $id,
                        'option_name' => $option_name,
                        'option_description' => $option_descriptions[$index] ?? null,
                    ]);
                }
            }

            // testimonial Section
            $customer_names = collect($request->customer_names);
            $service_names = collect($request->service_names);
            $testimonials = collect($request->testimonials);
            if ($customer_names->isNotEmpty()) {
                foreach ($customer_names as $index => $customer_name) {
                    SubServiceTestimonial::create([
                        'sub_service_id' => $id,
                        'customer_name' => $customer_name,
                        'service_name' => $service_names[$index] ?? null,
                        'testimonial' => $testimonials[$index] ?? null,
                    ]);
                }
            }

            // treatment Section
            $treatment_names = collect($request->treatment_names);
            $treatment_descriptions = collect($request->treatment_descriptions);
            // return $treatment_names;
            if ($treatment_names->isNotEmpty()) {
                foreach ($treatment_names as $index => $treatment_name) {
                    SubServiceTreatment::create([
                        'sub_service_id' => $id,
                        'treatment_name' => $treatment_name,
                        'treatment_description' => $treatment_descriptions[$index] ?? null,
                    ]);
                }
            }

            // Technology Section
            $technology_names = collect($request->technology_names);
            $technology_descriptions = collect($request->technology_descriptions);
            if ($technology_names->isNotEmpty()) {
                foreach ($technology_names as $index => $technology_name) {
                    SubServiceTechnology::create([
                        'sub_service_id' => $id,
                        'technology_name' => $technology_name,
                        'technology_description' => $technology_descriptions[$index] ?? null,
                    ]);
                }
            }

            DB::commit();

            return redirect()->back()->with('t-success', 'Sub Service  updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function editServiceFaq($id)
    {
        $data = ServiceFaq::find($id);

        return view('backend.layouts.subservicedetails.editServiceFaq', compact('data'));
    }
    public function editServiceType($id)
    {
        $data = SubServiceType::find($id);

        return view('backend.layouts.subservicedetails.edit_type', compact('data'));
    }

    public function editResult($id)
    {
        $data = SubServiceResult::find($id);

        return view('backend.layouts.subservicedetails.edit_result', compact('data'));
    }

    public function editTechnology($id)
    {
        $data = SubServiceTechnology::find($id);

        return view('backend.layouts.subservicedetails.edit_technology', compact('data'));
    }

    public function editTreatment($id)
    {
        $data = SubServiceTreatment::find($id);

        return view('backend.layouts.subservicedetails.edit_treatment', compact('data'));
    }

    public function editOption($id)
    {
        $data = SubServiceOption::find($id);

        // return $data;
        return view('backend.layouts.subservicedetails.edit_option', compact('data'));
    }

    public function editTestimonial($id)
    {
        $data = SubServiceTestimonial::find($id);

        // return $data;
        return view('backend.layouts.subservicedetails.edit_testimonial', compact('data'));
    }

    public function editCandidate($id)
    {
        $data = SubServiceCandidate::find($id);

        return view('backend.layouts.subservicedetails.edit_candidate', compact('data'));
    }

    public function editProcedure($id)
    {
        $data = SubServiceProcedure::find($id);

        return view('backend.layouts.subservicedetails.edit_procedure', compact('data'));
    }

    public function updateCandidate(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'candidate_name' => 'nullable|string|max:255',
        ]);

        $candidate = SubServiceCandidate::find($id);

        $candidate->update([
            'candidate_name' => $request->candidate_name,
        ]);

        return redirect()->route('admin.subservice-details.edit', $candidate->sub_service_id)->with('t-success', 'Service candidate updated successfully.');
    }

    public function updateProcedure(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'procedure_name' => 'nullable|string|max:255',
            'procedure_nameprocedure_description' => 'nullable|string',
        ]);

        // dd($request->all());
        $procedure = SubServiceProcedure::find($id);

        $procedure->update([
            'procedure_name' => $request->procedure_name,
            'procedure_description' => $request->procedure_description,
        ]);

        return redirect()->route('admin.subservice-details.edit', $procedure->sub_service_id)->with('t-success', 'Service procedure updated successfully.');
    }

    public function updateServiceFaq(Request $request, $id)
    {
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

    public function updateResult(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'result_name' => 'nullable|string|max:255',
            'result_description' => 'nullable|string',
        ]);

        $result = SubServiceResult::find($id);

        $result->update([
            'result_name' => $request->result_name,
            'result_description' => $request->result_description,
        ]);

        return redirect()->route('admin.subservice-details.edit', $result->sub_service_id)->with('t-success', 'Service FAQ updated successfully.');
    }

    public function updateTechnology(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'technology_name' => 'nullable|string|max:255',
            'technology_description' => 'nullable|string',
        ]);

        $technology = SubServiceTechnology::find($id);

        $technology->update([
            'technology_name' => $request->technology_name,
            'technology_description' => $request->technology_description,
        ]);

        return redirect()->route('admin.subservice-details.edit', $technology->sub_service_id)->with('t-success', 'Service technology updated successfully.');
    }

    public function updateOption(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'option_name' => 'nullable|string|max:255',
            'option_description' => 'nullable|string',
        ]);

        $result = SubServiceOption::find($id);

        $result->update([
            'option_name' => $request->option_name,
            'option_description' => $request->option_description,
        ]);

        return redirect()->route('admin.subservice-details.edit', $result->sub_service_id)->with('t-success', 'Service Option updated successfully.');
    }

    public function updateTreatment(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'treatment_name' => 'nullable|string|max:255',
            'treatment_description' => 'nullable|string',
        ]);

        $treatment = SubServiceTreatment::find($id);

        $treatment->update([
            'treatment_name' => $request->treatment_name,
            'treatment_description' => $request->treatment_description,
        ]);

        return redirect()->route('admin.subservice-details.edit', $treatment->sub_service_id)->with('t-success', 'Service treatment area updated successfully.');
    }

    public function updateTestimonial(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'service_name' => 'nullable|string|max:255',
            'testimonial' => 'nullable|string',
        ]);

        $result = SubServiceTestimonial::find($id);

        $result->update([
            'customer_name' => $request->customer_name,
            'service_name' => $request->service_name,
            'testimonial' => $request->testimonial,
        ]);

        return redirect()->route('admin.subservice-details.edit', $result->sub_service_id)->with('t-success', 'Service testimonial updated successfully.');
    }

    public function updateBenefit(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'benefit_title' => 'nullable|string|max:255',
            'benefit_sub_title' => 'nullable|string|max:255',
            'benefit_description' => 'nullable|string',
            'benefit_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $benefit = SubServiceBenefit::find($id);

        $imageName = null;

        if ($request->hasFile('benefit_image')) {
            if ($benefit->benefit_image) {
                $previousImagePath = public_path($benefit->benefit_image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
                $imageName = uploadImage($request->file('benefit_image'), 'subservice');
            } else {
                $imageName = uploadImage($request->file('benefit_image'), 'subservice');
            }
        } else {
            $imageName = $benefit->benefit_icon;
        }

        $benefit->update([
            'benefit_title' => $request->benefit_title,
            'benefit_sub_title' => $request->benefit_sub_title,
            'benefit_description' => $request->benefit_description,
            'benefit_icon' => $imageName,
        ]);

        return redirect()->route('admin.subservice-details.edit', $benefit->sub_service_id)->with('t-success', 'Benefit updated successfully.');
    }

    public function deleteBenefit($id)
    {
        $benefit = SubServiceBenefit::find($id);

        if (! $benefit) {
            return redirect()->back()->with('t-error', 'Service Benefit not found.');
        }

        $subServiceId = $benefit->sub_service_id; // Store sub_service_id before deletion

        // delete benefit_icon if has
        if ($benefit->benefit_icon) {
            $previousImagePath = public_path($benefit->benefit_icon);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $benefit->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service Benefit deleted successfully.');
    }

    public function deleteServiceFaq($id)
    {
        $serviceFaq = ServiceFaq::find($id);

        if (! $serviceFaq) {
            return redirect()->back()->with('t-error', 'Service FAQ not found.');
        }

        $subServiceId = $serviceFaq->sub_service_id; // Store sub_service_id before deletion
        $serviceFaq->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service FAQ deleted successfully.');
    }

    public function deleteCandidate($id)
    {
        $candidate = SubServiceCandidate::find($id);

        if (! $candidate) {
            return redirect()->back()->with('t-error', 'Service  not found.');
        }

        $subServiceId = $candidate->sub_service_id;
        $candidate->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service candidate deleted successfully.');
    }

    public function deleteProcedure($id)
    {
        $procedure = SubServiceProcedure::find($id);

        if (! $procedure) {
            return redirect()->back()->with('t-error', 'Service not found.');
        }

        $subServiceId = $procedure->sub_service_id;
        $procedure->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service candidate deleted successfully.');
    }

    public function deleteResult($id)
    {
        $result = SubServiceResult::find($id);

        if (! $result) {
            return redirect()->back()->with('t-error', 'Service not found.');
        }

        $subServiceId = $result->sub_service_id;
        $result->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service candidate deleted successfully.');
    }

    public function deleteTechnology($id)
    {
        $technology = SubServiceTechnology::find($id);

        if (! $technology) {
            return redirect()->back()->with('t-error', 'Service not found.');
        }

        $subServiceId = $technology->sub_service_id;
        $technology->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service technology deleted successfully.');
    }

    public function deleteOption($id)
    {
        $option = SubServiceOption::find($id);

        if (! $option) {
            return redirect()->back()->with('t-error', 'Service not found.');
        }

        $subServiceId = $option->sub_service_id;
        $option->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service option deleted successfully.');
    }

    public function deleteServiceType($id){
        $serviceType = SubServiceType::find($id);

        if (! $serviceType) {
            return redirect()->back()->with('t-error', 'Service type not found.');
        }

        $serviceType->delete();

        return redirect()->back()->with('t-success', 'Service type deleted successfully.');
    }

    public function deleteTreatment($id)
    {
        $treatment = SubServiceTreatment::find($id);

        if (! $treatment) {
            return redirect()->back()->with('t-error', 'Service not found.');
        }

        $subServiceId = $treatment->sub_service_id;
        $treatment->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service treatment deleted successfully.');
    }

    public function deleteTestimonial($id)
    {
        $testimonial = SubServiceTestimonial::find($id);

        if (! $testimonial) {
            return redirect()->back()->with('t-error', 'Service not found.');
        }

        $subServiceId = $testimonial->sub_service_id;
        $testimonial->delete();

        return redirect()->route('admin.subservice-details.edit', $subServiceId)->with('t-success', 'Service testimonial deleted successfully.');
    }


    public function updateServiceType(Request $request, $id){
        $request->validate([
            'type_title' => 'required|string|max:255',
            'type_description' => 'nullable|string',
        ]);

        $data  = SubServiceType::find($id);
        $data->update([
            'type_title' => $request->type_title,
            'type_description' => $request->type_description,
        ]);

        return redirect()->route('admin.subservice-details.edit', $data->sub_service_id)->with('t-success', 'Service type updated successfully.');
    }
}
