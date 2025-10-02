<?php

namespace App\Http\Controllers\Api\AfterBefore;

use App\Http\Controllers\Controller;
use App\Models\AfterBeforeCategory;
use App\Models\AfterBeforeGallery;
use App\Traits\ApiResponse;

class AfterBeforeGalleryController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $afterBeforeCategories = AfterBeforeCategory::select('id', 'category_name')->get();
        if ($afterBeforeCategories->isEmpty()) {
            return $this->error([], 'No After Before Category Found', 404);
        }

        return $this->success($afterBeforeCategories, 'After Before Category Fetched Successfully', 200);
    }

    public function getAfterBeforeGalleries($id)
    {
        $afterBeforeGalleries = AfterBeforeGallery::where('after_before_category_id', $id)->get();

        if ($afterBeforeGalleries->isEmpty()) {
            return $this->error([], 'No After Before Galleries Found', 404);
        }

        return $this->success($afterBeforeGalleries, 'After Before Galleries Fetched Successfully', 200);
    }

    public function getAfterBeforeSingleImage($id)
    {
        $image = AfterBeforeGallery::find($id);

        if (! $image) {
            return $this->error([], 'No After Before Gallery Found', 404);
        }

        return $this->success($image, 'After Before Gallery Fetched Successfully', 200);
    }
}
