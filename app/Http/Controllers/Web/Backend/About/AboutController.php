<?php

namespace App\Http\Controllers\Web\Backend\About;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $about_how_it_works = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', SectionEnum::ABOUT_HOW_IT_WORKS)->first();
        $about_beginning = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', SectionEnum::ABOUT_BEGINNING)->first();
        $about_vision = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', operator: SectionEnum::ABOUT_VISION)->first();
        $about_doctor = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', SectionEnum::ABOUT_DOCTOR)->first();

        return view('backend.layouts.cms.about.index', compact('about_how_it_works', 'about_beginning', 'about_vision', 'about_doctor'));
    }

    public function updateHowWork(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // dd($request->all());

        $about_how_it_works = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', SectionEnum::ABOUT_HOW_IT_WORKS)->first();

        $imageName = null;

        if ($request->hasFile('image_url')) {
            if ($about_how_it_works && $about_how_it_works->image_url) {
                $previousImagePath = public_path($about_how_it_works->image_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $imageName = uploadImage($request->file('image_url'), 'cms/about');
        } else {
            $imageName = $about_how_it_works->image_url;
        }

        CMS::updateOrCreate(
            ['page_name' => PageEnum::ABOUT, 'section_name' => SectionEnum::ABOUT_HOW_IT_WORKS],
            [
                'title' => $request->title,
                'description' => $request->description,
                'image_url' => $imageName,
            ]
        );

        return back()->with('t-success', 'How It Works section updated successfully.');
    }

    public function updateBeginning(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // dd($request->all());
        $about_beginning = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', SectionEnum::ABOUT_BEGINNING)->first();
        $imageName = null;

        if ($request->hasFile('image_url')) {
            if ($about_beginning && $about_beginning->image_url) {
                $previousImagePath = public_path($about_beginning->image_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $imageName = uploadImage($request->file('image_url'), 'cms/about');
        } else {
            $imageName = $about_beginning->image_url;
        }

        CMS::updateOrCreate(
            ['page_name' => PageEnum::ABOUT, 'section_name' => SectionEnum::ABOUT_BEGINNING],
            [
                'title' => $request->title,
                'description' => $request->description,
                'image_url' => $imageName,
            ]
        );

        return redirect()->route('admin.cms.about.index')->with('t-success', 'How It Works section updated successfully.');
    }

    public function doctorUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // dd($request->all());
        $about_beginning = CMS::where('page_name', PageEnum::ABOUT)->where('section_name', SectionEnum::ABOUT_DOCTOR)->first();
        $imageName = null;

        if ($request->hasFile('image_url')) {
            if ($about_beginning && $about_beginning->image_url) {
                $previousImagePath = public_path($about_beginning->image_url);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $imageName = uploadImage($request->file('image_url'), 'cms/about');
        } else {
            $imageName = $about_beginning->image_url;
        }

        CMS::updateOrCreate(
            ['page_name' => PageEnum::ABOUT, 'section_name' => SectionEnum::ABOUT_DOCTOR],
            [
                'title' => $request->title,
                'description' => $request->description,
                'image_url' => $imageName,
            ]
        );

        return redirect()->route('admin.cms.about.index')->with('t-success', 'Doctor section updated successfully.');
    }

    public function visionUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // dd($request->sub_title);

        CMS::updateOrCreate(
            ['page_name' => PageEnum::ABOUT, 'section_name' => SectionEnum::ABOUT_VISION],
            [
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'description' => $request->description,
            ]
        );

        return redirect()->route('admin.cms.about.index')->with('t-success', 'How It Works section updated successfully.');
    }
}
