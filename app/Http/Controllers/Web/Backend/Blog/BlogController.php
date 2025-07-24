<?php

namespace App\Http\Controllers\Web\Backend\Blog;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BlogController extends Controller
{
     /**
     * Display a listing of the resource.
     */
     public function index(Request $request){

        // dd('ok');
        $data =Blog::all();

        // return $data;
        if ($request->ajax()) {

           $data = Blog::with('category')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                 ->addColumn('image', function ($data) {
                    return '<img src="'.asset($data->image).'" class="img-fluid object-fit-cover" style="width: 70px; " alt="blog Image">';
                })
                ->addColumn('long_description', function ($data) {
                    $page_content       = $data->long_description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . '</p>';
                })
                ->addColumn('short_description', function ($data) {
                    $page_content       = $data->short_description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60) . '...' : $page_content;
                    return '<p>' . $short_page_content . '</p>';
                })
                ->addColumn('category_id',function($data){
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
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['long_description', 'action', 'status','image','short_description'])
                ->make(true);
        }

        return view('backend.layouts.blog.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        $categories = Category::all();
        return view('backend.layouts.blog.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = uploadImage($request->file('image'), 'blogs');
        }

        Blog::create([
            'title' => $request->input('title'),
            'short_description' => $request->input('short_description'),
            'long_description' => $request->input('long_description'),
            'category_id' => $request->input('category_id'),
            'image' => $imageName,
        ]);

        return redirect()->route('admin.blog.index')->with('t-success', 'Blog created successfully.');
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
        $data = Blog::findOrFail($id);
        $categories = Category::all();
        return view('backend.layouts.blog.edit', compact('data','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $blog = Blog::findOrFail($id);


        $imageName = null;

        if($request->hasFile('image')){
            if ($blog->image) {
                $previousImagePath = public_path($blog->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }

                $imageName = uploadImage($request->file('image'), 'blogs');
            }
        }else {
            $imageName = $blog->image; // Keep the old image if no new image is uploaded
        }

        $blog->title = $request->input('title');
        $blog->short_description = $request->input('short_description');
        $blog->long_description = $request->input('long_description');
        $blog->category_id = $request->input('category_id');
        $blog->image = $imageName; // Update the image path
        $blog->save();
        return redirect()->route('admin.blog.index')->with('t-success', 'Blog updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $blog = Blog::findOrFail($id);
        if ($blog->image) {
            $previousImagePath = public_path($blog->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

         // Delete the blog
        $blog->delete();

        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }


    public function change_status(int $id) {
        $data = Blog::findOrFail($id);
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        }
    }
}
