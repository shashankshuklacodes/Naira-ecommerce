<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OnTrendPick;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OnTrendPickController extends Controller
{
    public function index()
    {
        // First record fetch karo (ya empty model for first insert)
        $section = OnTrendPick::first() ?? new OnTrendPick();
        return view('admin-panel.homepage.on_trend_picks', compact('section'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'heading' => 'required|string|max:100',
            'subheading' => 'required|string|max:200',
            'cards' => 'required|array|min:1',
            'cards.*.title' => 'required|string|max:100',
            'cards.*.subtitle' => 'required|string|max:200',
            'cards.*.button_text' => 'required|string|max:50',
            'cards.*.button_url' => 'required|string|max:500',
            'cards.*.image' => 'nullable',
        ]);

        $cards = [];
        foreach ($request->cards as $index => $cardData) {
            $imagePath = $cardData['existing_image'] ?? null;

            // image upload handle
            if ($request->hasFile("cards.$index.image")) {
                // delete old if exists
                if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $request->file("cards.$index.image")->store('on-trend', 'public');
            }

            $cards[] = [
                'image' => $imagePath,
                'title' => $cardData['title'],
                'subtitle' => $cardData['subtitle'],
                'button_text' => $cardData['button_text'],
                'button_url' => $cardData['button_url'],
            ];
        }

        $data = [
            'heading' => $request->heading,
            'subheading' => $request->subheading,
            'cards' => $cards,
        ];

        // ✅ Check record
        $section = OnTrendPick::first();

        if ($section) {
            $section->update($data);
            $msg = 'On-Trend Picks Updated Successfully!';
        } else {
            OnTrendPick::create($data);
            $msg = 'On-Trend Picks Created Successfully!';
        }

        return redirect()->route('admin.on_trend_picks')->with('success', $msg);
    }
}
