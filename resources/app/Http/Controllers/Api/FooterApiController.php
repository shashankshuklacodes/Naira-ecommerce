<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Footer;

class FooterApiController extends Controller
{
    public function index()
    {
        $footer = Footer::getData(); // your existing helper

        return response()->json([
            'status' => true,
            'message' => 'Footer fetched successfully',
            'data' => $footer
        ]);
    }
}
