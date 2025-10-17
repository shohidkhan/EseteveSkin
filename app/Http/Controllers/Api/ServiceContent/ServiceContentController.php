<?php

namespace App\Http\Controllers\Api\ServiceContent;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use App\Traits\ApiResponse;

class ServiceContentController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $services = Service::select('id', 'title', 'image')->with('SubServices:id,name,service_id,slug')->get();

        return $services;
    }

    public function getSubServiceDetails($slug)
    {
        $subService = SubService::select('id', 'name', 'title', 'sub_title', 'description', 'banner_image', 'banner_text')->with('SubServiceDetails', 'serviceFaqs', 'subServiceBenefits', 'subServiceCandidates', 'subServiceTechnologies', 'subServiceTreatments', 'subServiceTestimonials', 'subServiceOptions', 'subServiceResults', 'subServiceProcedures','subServiceTypes')->where('slug', $slug)->first();

        return $subService;
    }
}
