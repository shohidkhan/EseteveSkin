<?php

namespace App\Http\Controllers\Web\Backend\Treatment;

use App\Http\Controllers\Controller;
use App\Http\Requests\TreatmentRequest;
use App\Models\Category;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class TreatmentController extends Controller
{
     public function index(Request $request)
    {
        $data = Treatment::all();

        // return $data;
        if ($request->ajax()) {

            $data = Treatment::with('category')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('treatment_image', function ($data) {
                    dd($data->treatment_image);
                    return '<img src="'.asset($data->treatment_image).'" class="img-fluid object-fit-cover" style="width: 70px; " alt="blog Image">';
                })
                ->addColumn('treatment_description', function ($data) {
                    $page_content = $data->treatment_description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60).'...' : $page_content;

                    return '<p>'.$short_page_content.'</p>';
                })

                ->addColumn('category_id', function ($data) {
                    return $data->category ? $data->category->name : '';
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
                                <a href="'.route('admin.blog.edit', ['blog' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['treatment_description', 'action', 'status', 'treatment_image'])
                ->make(true);
        }

        return view('backend.layouts.treatment.index', compact('data'));
    }


    public function create(){
        $categories  = Category::all();
        return view('backend.layouts.treatment.create',compact('categories'));
    }

    public function store(TreatmentRequest $request){
        $validated = $request->validated();

        $imageName = null;

        // return $request->file('treatment_image');
        if ($request->hasFile('treatment_image')) {
            $imageName = uploadImage($request->file('treatment_image'), 'treatments');
        }

        Treatment::create([
            'category_id' => $validated['category_id'],
            'treatment_name' => $validated['treatment_name'],
            'treatment_description' => $validated['treatment_description'],
            'price' => $validated['price'],
            'duration' => $validated['duration'], // fixed here
            'treatment_image' => $imageName,
        ]);

        return redirect()->route('admin.treatment.index')->with('t-success', 'Treatment created successfully.');
    }

}
