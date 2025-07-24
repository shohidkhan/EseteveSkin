<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){

        // dd('ok');
        $data = CMS::where('section_name', SectionEnum::BANNER)
            ->get();

        // return $data;
        if ($request->ajax()) {

           $data = CMS::where('section_name', SectionEnum::BANNER)
            ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('background_image', function ($data) {
                    return '<img src="'.asset($data->background_image).'" class="img-fluid object-fit-cover" style="width: 70px; " alt="Banner Image">';
                })
                ->addColumn('description', function ($data) {
                    $page_content = $data->description;
                    $short_page_content = strlen($page_content) > 160 ? substr($page_content, 0, 160).'...' : $page_content;

                    return '<p>'.$short_page_content.'</p>';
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
                                <a href="'.route('admin.cms.banner.edit', ['banner' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                            </div>';
                })
                ->rawColumns(['description', 'action', 'status','background_image'])
                ->make(true);
        }

        return view('backend.layouts.cms.banner.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
         $data = CMS::findOrFail($id);

        return view('backend.layouts.cms.banner.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = CMS::findOrFail($id);
        $data->title = $request->title;
        $data->description = $request->description;

        if ($request->hasFile('background_image')) {

                if ($data->background_image) {
                    $previousImagePath = public_path($data->background_image);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }

                $image = $request->file('background_image');
                $imageName = uploadImage($image, 'banner');
            } else {
                $imageName = $data->background_image;
            }

        $data->background_image = $imageName;
        $data->save();

        return redirect()->route('admin.cms.banner.index')->with('success', 'Banner updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = CMS::findOrFail($id);
         if ($data->background_image) {
            $previousImagePath = public_path($data->background_image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        $data->delete();
        return back()->with('t-success', 'Banner deleted successfully.');
    }

    public function change_status(int $id)
    {
        $data = CMS::findOrFail($id);
        if ($data->status == 'inactive') {

            // return $data;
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
