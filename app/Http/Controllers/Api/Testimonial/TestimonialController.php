<?php

namespace App\Http\Controllers\Api\Testimonial;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Traits\ApiResponse;

class TestimonialController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $testimonials = Testimonial::all();

        if ($testimonials->isEmpty()) {
            return $this->error([], 'No testimonials found', 404);
        }

        return $this->success($testimonials, 'Testimonials');
    }
}
