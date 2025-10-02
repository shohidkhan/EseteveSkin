<?php

namespace App\Http\Controllers\Web\Backend\CMS\Navigate;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;

class NavigateController extends Controller
{
       public function index(Request $request)
    {

        $data = CMS::select('id', 'title', 'sub_title', 'description','image_url')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_NAVIGATE)->first();

        return view('backend.layouts.cms.navigate.index', compact('data'));
    }



    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',

        ]);

        CMS::updateOrCreate(
            ['page_name' => PageEnum::HOME, 'section_name' => SectionEnum::HOME_NAVIGATE],
            [
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'description' => $request->description,
            ]
        );

        return redirect()->route('admin.cms.navigate.index')->with('t-success', 'Home Navigate content updated successfully.');
    }
}