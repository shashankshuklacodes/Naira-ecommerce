<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OnTrendPick;

class OnTrendPickApiController extends Controller
{
    public function index()
    {
        $section = OnTrendPick::first();

        if (!$section) {
            return response()->json([
                'status' => false,
                'message' => 'No On-Trend Picks data found',
                'data' => []
            ]);
        }

        $cards = collect($section->cards)->map(function ($card) {

            return [
                'image' => $card['image'] 
                    ? url('storage/' . $card['image']) 
                    : null,
                'title' => $card['title'],
                'subtitle' => $card['subtitle'],
                'button_text' => $card['button_text'],
                'button_url' => $card['button_url'],
            ];
        });

        return response()->json([
            'status' => true,
            'heading' => $section->heading,
            'subheading' => $section->subheading,
            'cards' => $cards
        ]);
    }
}
