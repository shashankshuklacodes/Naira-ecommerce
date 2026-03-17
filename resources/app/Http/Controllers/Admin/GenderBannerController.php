<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenSection;
use App\Models\WomenSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GenderBannerController extends Controller
{
    public function index()
    {
        $section = MenSection::first() ?? new MenSection();
        return view('admin-panel.homepage.men_section', compact('section'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner_title' => 'required|string|max:100',
            'banner_subtitle' => 'required|string|max:200',
            'banner_button_text' => 'required|string|max:50',
            'banner_button_url' => 'required|string|max:500',
            'section_title' => 'required|string|max:100',
            'active_tab' => 'required|in:Men,Women',
        ]);

        $data = $request->only([
            'banner_title',
            'banner_subtitle',
            'banner_button_text',
            'banner_button_url',
            'section_title',
            'active_tab'
        ]);

        // Handle image
        if ($request->hasFile('banner_image')) {
            $old = MenSection::first()?->banner_image;
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $data['banner_image'] = $request->file('banner_image')->store('men-section', 'public');
        }

        $section = MenSection::first();
        if ($section) {
            $section->update($data);
            $msg = 'Men Section Updated!';
        } else {
            MenSection::create($data);
            $msg = 'Men Section Created!';
        }

        return back()->with('success', $msg);
    }


    public function showForm()
    {
        $section = WomenSection::first() ?? new WomenSection();
        return view('admin-panel.homepage.women_section', compact('section'));
    }

    public function saveData(Request $request)
    {
        $request->validate([
            'banner_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'banner_title' => 'required|string|max:100',
            'banner_subtitle' => 'required|string|max:200',
            'banner_button_text' => 'required|string|max:50',
            'banner_button_url' => 'required|string|max:500',
            'section_title' => 'required|string|max:100',
            'active_tab' => 'required|in:Men,Women',
        ]);

        $data = $request->only([
            'banner_title',
            'banner_subtitle',
            'banner_button_text',
            'banner_button_url',
            'section_title',
            'active_tab'
        ]);

        if ($request->hasFile('banner_image')) {
            $old = WomenSection::first()?->banner_image;
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
            $data['banner_image'] = $request->file('banner_image')->store('women-section', 'public');
        }

        $section = WomenSection::first();
        if ($section) {
            $section->update($data);
            $msg = 'Women Section Updated!';
        } else {
            WomenSection::create($data);
            $msg = 'Women Section Created!';
        }

        return back()->with('success', $msg);
    }
}
