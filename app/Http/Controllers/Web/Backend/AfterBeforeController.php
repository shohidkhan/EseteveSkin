<?php

namespace App\Http\Controllers\Web\Backend;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AfterBeforeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = CMS::select('id', 'before_image', 'after_image')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_AFTER_BEFORES)->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('before_image', function ($data) {
                    return '<img src="'.asset($data->before_image).'" class="img-fluid object-fit-cover" style="width: 70px; height: 70px; " alt="blog Image">';
                })
                ->addColumn('after_image', function ($data) {
                    return '<img src="'.asset($data->after_image).'" class="img-fluid object-fit-cover" style="width: 70px; height: 70px; " alt="blog Image">';
                })


                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                              <a href="'.route('admin.cms.after-before.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <a href="'.route('admin.cms.after-before.destroy', ['id' => $data->id]).'" class="text-white btn btn-danger" title="Edit">
                              <i class="bi bi-trash"></i>
                              </a>

                            </a>
                            </div></div>';
                })
                ->rawColumns(['action', 'title', 'description',  'before_image', 'after_image'])
                ->make();
        }
        $data = CMS::select('id', 'title', 'sub_title', 'description')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_AFTER_BEFORE)->first();

        return view('backend.layouts.cms.after-before.index', compact('data'));
    }

    public function create()
    {
        return view('backend.layouts.cms.after-before.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'after_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'before_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ]);

        $before_image = uploadImage($request->file('before_image'), 'cms/after-before');
        $after_image = uploadImage($request->file('after_image'), 'cms/after-before');
        CMS::create([
            'page_name' => PageEnum::HOME,
            'section_name' => SectionEnum::HOME_AFTER_BEFORES,
            'before_image' => $before_image,
            'after_image' => $after_image,
        ]);

        return redirect()->route('admin.cms.after-before.index')->with('t-success', 'After Before created successfully.');
    }

    public function edit($id)
    {
        $data = CMS::find($id);

        return view('backend.layouts.cms.after-before.edit', compact('data'));
    }

    public function content(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        CMS::updateOrCreate(
            ['page_name' => PageEnum::HOME, 'section_name' => SectionEnum::HOME_AFTER_BEFORE],
            [
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'description' => $request->description,
            ]
        );

        return redirect()->route('admin.cms.after-before.index')->with('t-success', 'After Before content updated successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'after_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'before_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);
        $data = CMS::find($id);

        $before_image = null;
        $after_name = null;

        if ($request->hasFile('before_image')) {
            if ($data->before_image) {
                $imagePath = public_path($data->before_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            $before_image = uploadImage($request->file('before_image'), 'cms/after-before');
        } else {
            $before_image = $data->before_image;
        }

        // same for after image
        if ($request->hasFile('after_image')) {
            if ($data->after_image) {
                $imagePath = public_path($data->after_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            $after_image = uploadImage($request->file('after_image'), 'cms/after-before');
        } else {
            $after_image = $data->after_image;
        }

        $data->update([
            'before_image' => $before_image,
            'after_image' => $after_image,
        ]);

        return redirect()->route('admin.cms.after-before.index')->with('t-success', 'After Before updated successfully.');
    }


    public function destroy($id){
        $data = CMS::findOrFail($id);
        if ($data->before_image) {
            $previousImagePath = public_path($data->before_image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        if ($data->after_image) {
            $previousImagePath = public_path($data->after_image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $data->delete();

        return back()->with('t-success', 'Deleted successfully.');
    }
}