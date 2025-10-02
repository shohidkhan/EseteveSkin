<?php

namespace App\Http\Controllers\Web\Backend\ConditionTreat;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubConditionTreatRequest;
use App\Models\SubConditionTreat;
use App\Models\SubConditionTreatDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SubConditionTreatDetailsController extends Controller
{
    public function index(Request $request)
    {
        $data = SubConditionTreat::with('conditionTreat')->get();

        // return $data;
        if ($request->ajax()) {

            $data = SubConditionTreat::with('conditionTreat')->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('condition_treat_id', function ($data) {
                    return $data->conditionTreat ? $data->conditionTreat->condition_treat_name : 'N/A';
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
                                <a href="'.route('admin.sub-condition-treat-details.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status', 'condition_treat_id'])
                ->make(true);
        }

        return view('backend.layouts.sub_condition_treat_details.index', compact('data'));
    }

    public function edit($id)
    {
        $data = SubConditionTreat::find($id);

        return view('backend.layouts.sub_condition_treat_details.edit', compact('data'));
    }

    public function update(SubConditionTreatRequest $request, $id)
    {
        $validated = $request->validated();

        // return $request->all();

        DB::beginTransaction();
        try {
            $subConditionTreat = SubConditionTreat::findOrFail($id);

            // Treatments we want to update
            $treatments = [
                'botox',
                'dysport',
                'dermal_fillers',
                'morpheus',
                'opus_plasma',
                'tetra_co2',
                'clear_lift',
                'microneedling',
                'chemical_peels',
                'custom_facials',
                'bodytite',
                'accutite',
                'dyevl',
                'iv_drip_therapy',
                'hormone_therapy',
                'semaglutide',
                'laser_hair_removal',
                'laser_tattoo_removal',
                'nail_fungus_laser_treatment',
                'hormone_replacement_therapy',
            ];

            $data = [];

            foreach ($treatments as $treatment) {
                $imageField = "{$treatment}_image";
                $titleField = "{$treatment}_title";
                $descField = "{$treatment}_description";

                $imageName = null;

                // ✅ Correct way to check uploaded file
                if ($request->hasFile($imageField)) {
                    // Delete old image if exists
                    if ($subConditionTreat->subConditionTreatDetails && $subConditionTreat->subConditionTreatDetails->$imageField) {
                        $previousImagePath = public_path($subConditionTreat->subConditionTreatDetails->$imageField);
                        if (file_exists($previousImagePath)) {
                            unlink($previousImagePath);
                        }
                    }
                    // Upload new one
                    $imageName = uploadImage($request->file($imageField), 'conditiontreat');
                } else {
                    // Keep old one if exists
                    $imageName = $subConditionTreat->subConditionTreatDetails
                        ? $subConditionTreat->subConditionTreatDetails->$imageField
                        : null;
                }

                // Fill data for updateOrCreate
                $data[$titleField] = $validated[$titleField] ?? null;
                $data[$descField] = $validated[$descField] ?? null;
                $data[$imageField] = $imageName;
            }

            SubConditionTreatDetails::updateOrCreate(
                ['sub_condition_treat_id' => $id],
                $data
            );

            DB::commit();

            return redirect()->route('admin.sub-condition-treat-details.index')->with('t-success', 'Sub Condition Treat Details Updated Successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        SubConditionTreat::find($id)->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}
