<?php

namespace App\Http\Controllers\Web\Backend\AfterBeforeCategory;

use App\Http\Controllers\Controller;
use App\Models\AfterBeforeCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AfterBeforeCategoryController extends Controller
{
    public function index(Request $request)
    {

        // dd('ok');
        $data = AfterBeforeCategory::all();

        // return $data;
        if ($request->ajax()) {

            $data = AfterBeforeCategory::all();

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
                                <a href="'.route('admin.after-before-category.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.after_before_category.index', compact('data'));
    }

    public function create()
    {
        return view('backend.layouts.after_before_category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        AfterBeforeCategory::create([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.after-before-category.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $data = AfterBeforeCategory::find($id);

        return view('backend.layouts.after_before_category.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $category = AfterBeforeCategory::findOrFail($id);
        $category->update([
            'category_name' => $request->category_name,
        ]);

        return redirect()->route('admin.after-before-category.index')->with('t-success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        AfterBeforeCategory::findOrFail($id)->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}
