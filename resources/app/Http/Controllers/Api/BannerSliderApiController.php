<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;

class BannerSliderApiController extends Controller
{
    public function index()
    {
        $banners = Slider::where('status', 'active')
                        ->latest()
                        ->get();

        return response()->json([
            'status' => true,
            'message' => 'Banner sliders fetched successfully',
            'data' => $banners
        ]);
    }
}
