<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerSliderController extends Controller
{
    public function index()
    {
        // Fetch first slider or null
        $banner = Slider::first();

        return view('admin-panel.homepage.banner_slider', compact('banner'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'slides' => 'required|array|min:1',
            'slides.*.title' => 'required|string|max:255',
            'slides.*.desc' => 'required|string|max:500',
            'slides.*.image' => 'nullable',
        ]);

        $slides = [];

        foreach ($request->slides as $index => $slideData) {
            $imagePath = $slideData['existing_image'] ?? null;

            // If new image uploaded
            if ($request->hasFile("slides.$index.image")) {
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("slides.$index.image")->store('sliders', 'public');
            }

            $slides[] = [
                'image' => $imagePath,
                'title' => $slideData['title'],
                'desc'  => $slideData['desc'],
            ];
        }

        // Check if any slider already exists
        $slider = Slider::first();

        if ($slider) {
            $slider->update(['slides' => $slides]);
            $msg = 'Banner Slider Updated Successfully!';
        } else {
            Slider::create(['slides' => $slides]);
            $msg = 'Banner Slider Created Successfully!';
        }

        return redirect()->route('admin.banner_slider')->with('success', $msg);
    }
}
