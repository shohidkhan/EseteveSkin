<?php

namespace App\Http\Controllers\Api\CMS;

use App\Enum\PageEnum;
use App\Enum\SectionEnum;
use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Models\Service;
use App\Models\Testimonial;
use App\Traits\ApiResponse;

class HomeController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $banner = CMS::select('id', 'title', 'description')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::BANNER)->first();

        $services = Service::select('id', 'title', 'image')->with('SubServices:id,name,service_id')->latest()->take(4)->get();

        $potential = CMS::select('id', 'title', 'description', 'sub_title', 'image_url')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_POTENTIAL)->first();

        $navigate = CMS::select('id', 'title', 'sub_title', 'description')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_NAVIGATE)->first();

        $afterBefore = CMS::select('id', 'title', 'sub_title', 'description')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_AFTER_BEFORE)->first();

        $afterBeforeItems = CMS::select('id', 'before_image', 'after_image')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_AFTER_BEFORES)->get();

        $homeWhyChoose = CMS::select('id', 'title', 'sub_title', 'description', 'image_url')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_WHY_CHOOSE)->first();
        $stuff = CMS::select('id', 'title', 'sub_title', 'description', 'image_url')->where('page_name', PageEnum::HOME)->where('section_name', SectionEnum::HOME_STUFF)->first();

        $testimonials = Testimonial::get();
        $data = [
            'banner' => $banner,
            'services' => $services,
            'potential' => $potential,
            'navigate' => $navigate,
            'afterBefore' => $afterBefore,
            'afterBeforeItems' => $afterBeforeItems,
            'homeWhyChoose' => $homeWhyChoose,
            'stuff' => $stuff,

        ];

        return $this->success($data,'home data',200);
    }
}
