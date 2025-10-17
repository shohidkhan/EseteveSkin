<?php

namespace App\Http\Controllers\Web\Backend\SubService;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SubServiceController extends Controller
{
    public function index(Request $request)
    {
        $data = Service::all();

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
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.subservice.index', compact('data'));
    }

    public function edit($id)
    {
        $data = Service::with('SubServices')->find($id);

        return view('backend.layouts.subservice.edit', compact('data'));
    }

    public function subserviceConfig($id)
    {
        $data = SubService::find($id);

        return $data;
    }

    public function update(Request $request, $id)
    {
        // return $request->all();
        $request->validate([
            'sub_service_id' => 'required|exists:sub_services,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'sub_title' => 'nullable|string',
            'banner_text' => 'nullable|string',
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
            'is_others' => 'nullable|boolean',
            'is_others2' => 'nullable|boolean',
            'is_type' => 'nullable|boolean',
        ]);

        try{
            $subService = SubService::find($id);

            $imageName = null;

            if ($request->hasFile('banner_image')) {
                if ($subService->banner_image) {
                    $previousImagePath = public_path($subService->banner_image);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                    $imageName = uploadImage($request->file('banner_image'), 'subservice');
                } else {
                    $imageName = uploadImage($request->file('banner_image'), 'subservice');
                }
            } else {
                if ($subService->banner_image) {
                    $imageName = $subService->banner_image;
                } else {
                    $imageName = null;
                }
            }

            // dd($request->boolean('is_others'));

            // dd($imageName);
            $subService->update([
                'title' => $request->title,
                'banner_text' => $request->banner_text,
                'banner_image' => $imageName,
                'description' => $request->description,
                'sub_title' => $request->sub_title,
                'is_definition' => $request->is_definition ?? 0,
                'is_benefits' => $request->is_benefits ?? 0,
                'is_candidate' => $request->is_candidate ?? 0,
                'is_procedure' => $request->is_procedure ?? 0,
                'is_result' => $request->is_result ?? 0,
                'is_difference' => $request->is_difference ?? 0,
                'is_consultation' => $request->is_consultation ?? 0,
                'is_how_works' => $request->is_how_works ?? 0,
                'is_recovery' => $request->is_recovery ?? 0,
                'is_choose' => $request->is_choose ?? 0,
                'is_treatment' => $request->is_treatment ?? 0,
                'is_technology' => $request->is_technology ?? 0,
                'is_option' => $request->is_option ?? 0,
                'is_after_before' => $request->is_after_before ?? 0,
                'is_faq' => $request->is_faq ?? 0,
                'is_process' => $request->is_process ?? 0,
                'is_versa' => $request->is_versa ?? 0,
                'is_testimonial' => $request->is_testimonial ?? 0,
                'is_others' => $request->boolean('is_others') ?? 0,
                'is_others2' => $request->boolean('is_others2') ?? 0,
                'is_type' => $request->boolean('is_type') ?? 0,
            ]);

            return redirect()->back()->with('t-success', 'Sub Service updated successfully.');
        }catch(\Exception $e){
            return back()->with('t-error', $e->getMessage());
        }


    }
}
