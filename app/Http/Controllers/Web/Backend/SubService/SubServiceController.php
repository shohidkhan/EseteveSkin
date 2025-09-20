<?php

namespace App\Http\Controllers\Web\Backend\SubService;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SubServiceController extends Controller
{

    public function index(Request $request){
         $data =Service::all();

        // return $data;
        if ($request->ajax()) {

           $data = Service::all();

            return DataTables::of($data)
                ->addIndexColumn()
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
                                <a href="'.route('admin.subservice.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.subservice.index', compact('data'));
    }


    public function edit($id){
        $data = Service::with('SubServices')->find($id);
        return view('backend.layouts.subservice.edit', compact('data'));
    }

    public function subserviceDetails($id){
        $data = SubService::find($id);
        return $data;
    }

    public function update(Request $request,$id){
        $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sub_title' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_definition' => 'nullable|boolean',
            'is_benefits' => 'nullable|boolean',
            'is_candidate' => 'nullable|boolean',
            'is_procedure' => 'nullable|boolean',
            'is_result' => 'nullable|boolean',
            'is_difference' => 'nullable|boolean',
            'is_consultation' => 'nullable|boolean',
            'is_how_works' => 'nullable|boolean',
            'is_recovery' => 'nullable|boolean',
            'is_choose' => 'nullable|boolean',
            'is_treatment' => 'nullable|boolean',
            'is_technology' => 'nullable|boolean',
            'is_after_before' => 'nullable|boolean',
            'is_versa' => 'nullable|boolean',
            'is_option' => 'nullable|boolean',
            'is_process' => 'nullable|boolean',
            'is_faq' => 'nullable|boolean',
        ]);

        $subService =  SubService::find($id);

        $imageName = null;

        if($request->hasFile('banner_image')){
            if ($subService->banner_image) {
                $previousImagePath = public_path($subService->banner_image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
                $imageName = uploadImage($request->file('banner_image'), 'subservice');
            }else{
                $imageName = uploadImage($request->file('banner_image'), 'subservice');
            }
        }else {
            $imageName = $subService->banner_image; // Keep the old image if no new image is uploaded
        }

        // dd($imageName);
        $subService->update([
            'title' => $request->title,
            'banner_image' => $imageName,
            'description' => $request->description,
            'sub_title' => $request->sub_title,
            'is_definition' => $request->is_definition,
            'is_benefits' => $request->is_benefits,
            'is_candidate' => $request->is_candidate,
            'is_procedure' => $request->is_procedure,
            'is_result' => $request->is_result,
            'is_difference' => $request->is_difference,
            'is_consultation' => $request->is_consultation,
            'is_how_works' => $request->is_how_works,
            'is_recovery' => $request->is_recovery,
            'is_choose' => $request->is_choose,
            'is_treatment' => $request->is_treatment,
            'is_technology' => $request->is_technology,
            'is_option' => $request->is_option,
            'is_after_before' => $request->is_after_before,
            'is_faq' => $request->is_faq,
            'is_process' => $request->is_process,
            'is_versa' => $request->is_versa,
        ]);

        return redirect()->back()->with('t-success', 'Sub Service updated successfully.');
    }
}
