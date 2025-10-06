<?php

namespace App\Http\Controllers\Web\Backend\ConditionTreat;

use App\Http\Controllers\Controller;
use App\Models\ConditionTreat;
use App\Models\SubConditionTreat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
    use Illuminate\Support\Str;

class ConditionTreatController extends Controller
{
    public function index(Request $request)
    {
        $data = ConditionTreat::all();

        if ($request->ajax()) {

            $data = ConditionTreat::all();
            //  return $data;

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.condition-treat.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.condition_treat.index', compact('data'));
    }

    public function create()
    {
        return view('backend.layouts.condition_treat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'condition_treat_name' => 'required|string|max:255',
            'condition_treat_description' => 'nullable|string',
            'names' => 'nullable|array',
            'names.*' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $conditionTreat = ConditionTreat::create([
                'condition_treat_name' => $validated['condition_treat_name'],
                'condition_treat_description' => $validated['condition_treat_description'] ?? null,
            ]);

            if (! empty($validated['names'])) {
                $conditionTreat->subConditionTreats()->createMany(
                    collect($validated['names'])->map(fn ($name) => [
                        'name' => $name,
                        'slug'=> Str::slug($name,'-'),
                    ])->toArray()
                );
            }

            DB::commit();

            return redirect()->route('admin.condition-treat.index')->with('t-success', 'Condition Treat created successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = ConditionTreat::find($id);

        return view('backend.layouts.condition_treat.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'condition_treat_name' => 'required|string|max:255',
            'condition_treat_description' => 'nullable|string',
            'names' => 'nullable|array',
            'names.*' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {

            $conditionTreat = ConditionTreat::find($id);
            $conditionTreat->update([
                'condition_treat_name' => $validated['condition_treat_name'],
                'condition_treat_description' => $validated['condition_treat_description'] ?? null,
            ]);

            // if(empty($validated['names'])){
            //     return $validated['names'];
            // }else{
            //     return 'not found';
            // }

            if (! empty($validated['names'])) {
                $filteredNames = collect($validated['names'])
                    ->filter(fn ($name) => ! empty($name)) // remove null/empty strings
                    ->map(fn ($name) => ['name' => $name])
                    ->toArray();

                if (! empty($filteredNames)) {
                    $conditionTreat->subConditionTreats()->createMany($filteredNames);
                }
            }

            DB::commit();

            return redirect()->route('admin.condition-treat.index')->with('t-success', 'Condition Treat updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function editSubConditionTreat($id)
    {
        $data = SubConditionTreat::find($id);

        return view('backend.layouts.condition_treat.edit_sub_condition_treat', compact('data'));
    }

    public function updateSubConditionTreat(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $subConditionTreat = SubConditionTreat::find($id);
        $subConditionTreat->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.condition-treat.edit', $subConditionTreat->condition_treat_id)->with('t-success', 'Sub Condition Treat updated successfully');
    }

    public function deleteSubConditionTreat($id)
    {
        $subConditionTreat = SubConditionTreat::find($id);
        $subConditionTreat->delete();

        return redirect()->back()->with('t-success', 'Sub Condition Treat deleted successfully');
    }

    public function delete($id)
    {
        $conditionTreat = ConditionTreat::find($id);
        $conditionTreat->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}