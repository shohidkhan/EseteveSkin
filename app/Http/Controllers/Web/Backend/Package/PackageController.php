<?php

namespace App\Http\Controllers\Web\Backend\Package;

use App\Http\Controllers\Controller;
use App\Http\Requests\PackageRequest;
use App\Models\Category;
use App\Models\Package;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {
        $data = Package::all();

        // return $data;
        if ($request->ajax()) {

            $data = Package::with('treatment')->get();

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('package_description', function ($data) {
                    $page_content = $data->package_description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60).'...' : $page_content;

                    return '<p>'.$short_page_content.'</p>';
                })
                ->addColumn('package_session_details', function ($data) {
                    $page_content = $data->package_session_details;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60).'...' : $page_content;

                    return '<p>'.$short_page_content.'</p>';
                })

                ->addColumn('treatment_id', function ($data) {
                    return $data->treatment ? $data->treatment->treatment_name : '';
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
                                <a href="'.route('admin.package.edit', ['package' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['package_session_details', 'action', 'status', 'package_description','treatment_id'])
                ->make(true);
        }

        return view('backend.layouts.package.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories =  Category::all();
        return view('backend.layouts.package.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PackageRequest $request)
    {
        $validate  = $request->validated();


        Package::create($validate);

        return redirect()->route('admin.package.index')->with('t-success', 'Package created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Package::findOrFail($id);
        $categories = Category::all();
        $treatments = Treatment::all();
        return view('backend.layouts.package.edit', compact('data', 'categories','treatments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PackageRequest $request, string $id)
    {
        $validate  =  $request->validated();

        $data = Package::findOrFail($id);
        $data->update($validate);
        return redirect()->route('admin.package.index')->with('t-success', 'Package updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data =  Package::find($id);
        $data->delete();
        return response()->json([
                'success' => true,
                'message' => 'Deleted Successfully.',
                'data' => $data,
        ]);
    }

    public function getTreatment($id){
        $data = Treatment::where('category_id', $id)->get();
        return $data;
    }

    public function change_status(int $id)
    {
        $data = Package::findOrFail($id);
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        }
    }
}