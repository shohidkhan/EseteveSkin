<?php

namespace App\Http\Controllers\Web\Backend\ConditionTreat;

use Illuminate\Http\Request;
use App\Models\ConditionTreat;
use Yajra\DataTables\DataTables;
use App\Models\SubConditionTreat;
use App\Http\Controllers\Controller;

class ConditionTreatConfigController extends Controller
{
    public function index(Request $request){
         $data =ConditionTreat::all();

         if ($request->ajax()) {

             $data = ConditionTreat::all();
            //  return $data;

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.condition-treat-config.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.condition_treat_config.index', compact('data'));
    }


    public function edit($id){
        $data = ConditionTreat::find($id);
        return view('backend.layouts.condition_treat_config.edit', compact('data'));
    }

    public function show($id){
        $subConditionTreat = SubConditionTreat::find($id);
        return $subConditionTreat;
    }

    public function update(Request $request,$id){
        $request->validate([
            'sub_condition_treat_id' => 'required|exists:sub_condition_treats,id',
            'title' =>  'required|string|max:255',
            'banner_text' => 'required|string',
            'description' => 'required|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_botox' => 'nullable|boolean',
            'is_dysport' => 'nullable|boolean',
            'is_dermal_fillers' => 'nullable|boolean',
            'is_morpheus' => 'nullable|boolean',
            'is_opus_plasma' => 'nullable|boolean',
            'is_tetra_co2' => 'nullable|boolean',
            'is_clear_lift' => 'nullable|boolean',
            'is_microneedling' => 'nullable|boolean',
            'is_chemical_peels' => 'nullable|boolean',
            'is_custom_facials' => 'nullable|boolean',
            'is_bodytite' => 'nullable|boolean',
            'is_facetite' => 'nullable|boolean',
            'is_accutite' => 'nullable|boolean',
            'is_dyevl' => 'nullable|boolean',
            'is_dyevlis_iv_drip_therapy' => 'nullable|boolean',
            'is_hormone_therapy' => 'nullable|boolean',
            'is_hormone_therapyis_semaglutide' => 'nullable|boolean',
            'is_laser_hair_removal' => 'nullable|boolean',
            'is_laser_tattoo_removal' => 'nullable|boolean',
            'is_nail_fungus_laser_treatment' => 'nullable|boolean',
            'is_hormone_replacement_therapy' => 'nullable|boolean',
        ]);

        $subConditionTreat = SubConditionTreat::find($request->sub_condition_treat_id);

        $imageName = null;

        if($request->hasFile('banner_image')){
            if ($subConditionTreat->banner_image) {
                $previousImagePath = public_path($subConditionTreat->banner_image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
                $imageName = uploadImage($request->file('banner_image'), 'conditiontreat');
            }else{
                $imageName = uploadImage($request->file('banner_image'), 'conditiontreat');
            }
        }else {
            if($subConditionTreat->banner_image){
                $imageName = $subConditionTreat->banner_image;
            }else{
                $imageName = null;
            }
        }

        $subConditionTreat->update([
            'title' => $request->title,
            'banner_text' => $request->banner_text,
            'description' => $request->description,
            'banner_image' => $imageName,
            'is_botox' => $request->is_botox ?? 0,
            'is_dysport' => $request->is_dysport ?? 0,
            'is_dermal_fillers' => $request->is_dermal_fillers ?? 0,
            'is_morpheus' => $request->is_morpheus ?? 0,
            'is_opus_plasma' => $request->is_opus_plasma ?? 0,
            'is_tetra_co2' => $request->is_tetra_co2 ?? 0,
            'is_clear_lift' => $request->is_clear_lift ?? 0,
            'is_microneedling' => $request->is_microneedling ?? 0,
            'is_chemical_peels' => $request->is_chemical_peels ?? 0,
            'is_custom_facials' => $request->is_custom_facials ?? 0,
            'is_bodytite' => $request->is_bodytite ?? 0,
            'is_facetite' => $request->is_facetite ?? 0,
            'is_accutite' => $request->is_accutite ?? 0,
            'is_dyevl' => $request->is_dyevl ?? 0,
            'is_dyevlis_iv_drip_therapy' => $request->is_dyevlis_iv_drip_therapy ?? 0,
            'is_hormone_therapy' => $request->is_hormone_therapy ?? 0,
            'is_hormone_therapyis_semaglutide' => $request->is_hormone_therapyis_semaglutide ?? 0,
            'is_laser_hair_removal' => $request->is_laser_hair_removal ?? 0,
            'is_laser_tattoo_removal' => $request->is_laser_tattoo_removal ?? 0,
            'is_nail_fungus_laser_treatment' => $request->is_nail_fungus_laser_treatment ?? 0,
            'is_hormone_replacement_therapy' => $request->is_hormone_replacement_therapy ?? 0,
        ]);

        return redirect()->back()->with('t-success','Condition Treat Updated Successfully');
    }
}
