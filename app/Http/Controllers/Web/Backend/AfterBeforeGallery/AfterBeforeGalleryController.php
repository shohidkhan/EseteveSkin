<?php

namespace App\Http\Controllers\Web\Backend\AfterBeforeGallery;

use App\Http\Controllers\Controller;
use App\Models\AfterBeforeCategory;
use App\Models\AfterBeforeGallery;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\After;
use Yajra\DataTables\DataTables;

class AfterBeforeGalleryController extends Controller
{
     public function index(Request $request){

        // dd('ok');
        $data =AfterBeforeGallery::all();

        // return $data;
        if ($request->ajax()) {

           $data = AfterBeforeGallery::all( );

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    return '<img src="'.asset($data->image).'" class="img-fluid object-fit-cover" style="width: 70px; " alt="blog Image">';
                })
                ->addColumn('after_before_category_id',function($data){
                    return $data->category ? $data->category->category_name : '';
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
                                <a href="'.route('admin.after-before-gallery.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns([ 'action', 'status','image','after_before_category_id'])
                ->make(true);
        }

        return view('backend.layouts.after_before_gallery.index', compact('data'));
    }


    public function create(){
        $data =  AfterBeforeCategory::all();

        return view('backend.layouts.after_before_gallery.create', compact('data'));
    }


    public function store(Request $request){
        $request->validate([
            'after_before_category_id' => 'required|exists:after_before_categories,id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = uploadImage($request->file('image'), 'cms/after-before');
        }

        AfterBeforeGallery::create([
            'after_before_category_id' => $request->input('after_before_category_id'),
            'image' => $imageName,
        ]);

        return redirect()->route('admin.after-before-gallery.index')->with('t-success', 'After Before Gallery created successfully.');
    }



     public function edit($id){
        $categories =  AfterBeforeCategory::all();
        $data =  AfterBeforeGallery::find($id);

        return view('backend.layouts.after_before_gallery.edit', compact('data','categories'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'after_before_category_id' => 'required|exists:after_before_categories,id',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = AfterBeforeGallery::find($id);

        $imageName = null;
        if ($request->hasFile('image')) {
            if ($data->image) {
                $previousImagePath = public_path($data->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $imageName = uploadImage($request->file('image'), 'cms/after-before');
        }else{
            $imageName = $data->image;
        }

        $data->update([
            'after_before_category_id' => $request->input('after_before_category_id'),
            'image' => $imageName,
        ]);

        return redirect()->route('admin.after-before-gallery.index')->with('t-success', 'After Before Gallery updated successfully.');
    }


    public function statusChange($id){
        $data = AfterBeforeGallery::find($id);
        if ($data->status == 'active') {
            $data->update(['status' => 'inactive']);
        } else {
            $data->update(['status' => 'active']);
        }
        return response()->json([
            't-success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }


    public function destroy($id){
        $data = AfterBeforeGallery::find($id);
        if($data->image){
            $previousImagePath = public_path($data->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}