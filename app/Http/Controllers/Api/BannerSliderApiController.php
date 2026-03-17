<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;

class BannerSliderApiController extends Controller
{
    public function index()
    {
        $slider = Slider::first();

        if (!$slider) {
            return response()->json([
                'status' => false,
                'message' => 'No banners found',
                'data' => []
            ]);
        }

        $slides = collect($slider->slides)->map(function ($slide) {

            return [
                'image' => url('storage/sliders/' . basename($slide['image'])),
                'title' => $slide['title'] ?? null,
                'desc' => $slide['desc'] ?? null
            ];
        });

        return response()->json([
            'status' => true,
            'message' => 'Banner sliders fetched successfully',
            'data' => $slides
        ]);
    }
}
