<?php

namespace App\Http\Controllers;

use App\Models\Innercategory;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class UserProductController extends Controller
{
    public function index()
    {
        // $products = Product::latest()->get(); // All products
        // return view('frontend.pages.all-products', compact('products'));
        $products = Product::latest()->get()->map(function ($product) {

            $product->thumbnail = asset('storage/' . $product->thumbnail);

            $product->images = collect(json_decode($product->images))->map(function ($img) {
                return asset('storage/' . $img);
            });

            return $product;
        });
        return response()->json([
            'status' => true,
            'message' => 'Products fetched successfully',
            'data' => $products
        ]);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        // return view('frontend.pages.product-details', compact('product'));
        return response()->json([
            'status' => true,
            'message' => 'product fetched successfully',
            'data' => $product
        ]);
    }

    public function productsByInnercategory($id)
    {
        $products = Product::where('innercategory_id', $id)->latest()->get();
        // return view('frontend.pages.all-products', compact('products'));
        return response()->json([
            'status' => true,
            'message' => 'Products fetched successfully',
            'data' => $products
        ]);
    }
}
