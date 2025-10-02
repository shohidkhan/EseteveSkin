<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;

class PotentialController extends Controller
{
      public function index(Request $request)
    {

        $data = CMS::select('id', 'title', 'sub_title', 'description','image_url')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_POTENTIAL)->first();

        return view('backend.layouts.cms.potential.index', compact('data'));
    }



    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ]);
         $data = CMS::select('id', 'title', 'sub_title', 'description','image_url')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_POTENTIAL)->first();

         if ($request->hasFile('image_url')) {
            if ($data && $data->image_url) {
                $previousImagePath = public_path($data->image_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $imageName = uploadImage($request->file('image_url'), 'cms/potential');
        } else {
            $imageName = $data->image_url;
        }



        CMS::updateOrCreate(
            ['page_name' => PageEnum::HOME, 'section_name' => SectionEnum::HOME_POTENTIAL],
            [
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'description' => $request->description,
                'image_url' => $imageName
            ]
        );

        return redirect()->route('admin.cms.potential.index')->with('t-success', 'Potential content updated successfully.');
    }


}