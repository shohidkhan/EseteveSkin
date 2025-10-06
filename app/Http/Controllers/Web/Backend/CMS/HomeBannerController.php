<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HomeBannerController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = CMS::select('id', 'background_image')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_BANNERS)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('background_image', function ($data) {
                    return '<img src="'.asset($data->background_image).'" class="img-fluid object-fit-cover" style="width: 50px; height: 50px; " alt="blog Image">';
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
                              <a href="'.route('admin.cms.home.banner.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="'.route('admin.cms.home.banner.destroy', ['id' => $data->id]).'" class="text-white btn btn-danger" >
                              <i class="bi bi-trash"></i>
                            </a>
                            </div></div>';
                })
                ->rawColumns(['action', 'title', 'description', 'status', 'background_image'])
                ->make();
        }
        $data = CMS::select('id', 'title', 'sub_title')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_BANNER)->first();

        return view('backend.layouts.cms.home-banner.index', compact('data'));
    }
    public function  create(){
        return view('backend.layouts.cms.home-banner.create');
    }

    public function content(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
        ]);


        CMS::updateOrCreate(
            ['page_name' => PageEnum::HOME, 'section_name' => SectionEnum::HOME_BANNER],
            [
                'title' => $request->title,
                'sub_title' => $request->sub_title,
            ]
        );

        return redirect()->route('admin.cms.home.banner.index')->with('t-success', 'Home Banner content updated successfully.');
    }

    public function store(Request $request){
        $request->validate([
            'background_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $background_image = uploadImage($request->file('background_image'), 'cms/home-banner');
        CMS::create([
            'page_name' => PageEnum::HOME,
            'section_name' => SectionEnum::HOME_BANNERS,
            'background_image' => $background_image,
        ]);

        return redirect()->route('admin.cms.home.banner.index')->with('t-success', 'Home Banner Background image added successfully.');
    }

    public function edit($id){
        $data = CMS::findOrFail($id);
        return view('backend.layouts.cms.home-banner.edit', compact('data'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $data = CMS::findOrFail($id);

        $imageName = null;
        if ($request->hasFile('background_image')) {
            if ($data->background_image) {
                $previousImagePath = public_path($data->background_image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $background_image = uploadImage($request->file('background_image'), 'cms/home-banner');
            $imageName = $background_image;
        }else{
            $imageName = $data->background_image;
        }

        $data->update([
            'background_image' => $imageName
        ]);

        return redirect()->route('admin.cms.home.banner.index')->with('t-success', 'Home Banner Background image updated successfully.');
    }

    public function destroy($id){
        $data = CMS::findOrFail($id);
        if ($data->background_image) {
            $previousImagePath = public_path($data->background_image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();

        return back()->with('t-success', 'Deleted successfully.');
    }
}