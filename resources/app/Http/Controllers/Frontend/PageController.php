<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // public function index()
    // {
    //     // 👕 First 4 Men Products (Best Sellers)
    //     $menBestSellers = Product::where('gender', 'Men')
    //         ->where('status', 'active')
    //         ->take(3)
    //         ->get();

    //     // 👔 All Men Products except first 4
    //     $allMenProducts = Product::where('gender', 'Men')
    //         ->where('status', 'active')
    //         ->skip(3)
    //         ->take(1000)
    //         ->get();

    //     // 👩‍🦰 First 4 Women Products (Best Sellers)
    //     $womenBestSellers = Product::where('gender', 'Women')
    //         ->where('status', 'active')
    //         ->take(3)
    //         ->get();

    //     // 👗 All Women Products except first 4
    //     $allWomenProducts = Product::where('gender', 'Women')
    //         ->where('status', 'active')
    //         ->skip(3)
    //         ->take(1000)
    //         ->get();

    //     return response()->json([
    //         'status' => true,
    //         'men_best_sellers' => $menBestSellers,
    //         'men_products' => $allMenProducts,
    //         'women_best_sellers' => $womenBestSellers,
    //         'women_products' => $allWomenProducts
    //     ]);

    //     // return view('frontend.pages.index', compact(
    //     //     'menBestSellers',
    //     //     'allMenProducts',
    //     //     'womenBestSellers',
    //     //     'allWomenProducts'

    //     // ));
    // }


   public function index()
{
    // 👕 First 3 Men Products
    $menBestSellers = Product::where('gender', 'Men')
        ->where('status', 'active')
        ->take(3)
        ->get()
        ->map(function ($product) {

            $product->thumbnail = asset('storage/' . $product->thumbnail);

            $product->images = collect(json_decode($product->images))->map(function ($img) {
                return asset('storage/' . $img);
            });

            return $product;
        });

    // 👔 Remaining Men Products
    $allMenProducts = Product::where('gender', 'Men')
        ->where('status', 'active')
        ->skip(3)
        ->take(1000)
        ->get()
        ->map(function ($product) {

            $product->thumbnail = asset('storage/' . $product->thumbnail);

            $product->images = collect(json_decode($product->images))->map(function ($img) {
                return asset('storage/' . $img);
            });

            return $product;
        });

    // 👩 Women Best Sellers
    $womenBestSellers = Product::where('gender', 'Women')
        ->where('status', 'active')
        ->take(3)
        ->get()
        ->map(function ($product) {

            $product->thumbnail = asset('storage/' . $product->thumbnail);

            $product->images = collect(json_decode($product->images))->map(function ($img) {
                return asset('storage/' . $img);
            });

            return $product;
        });

    // 👗 Remaining Women Products
    $allWomenProducts = Product::where('gender', 'Women')
        ->where('status', 'active')
        ->skip(3)
        ->take(1000)
        ->get()
        ->map(function ($product) {

            $product->thumbnail = asset('storage/' . $product->thumbnail);

            $product->images = collect(json_decode($product->images))->map(function ($img) {
                return asset('storage/' . $img);
            });

            return $product;
        });

    return response()->json([
        'status' => true,
        'men_best_sellers' => $menBestSellers,
        'men_products' => $allMenProducts,
        'women_best_sellers' => $womenBestSellers,
        'women_products' => $allWomenProducts
    ]);
}



    public function history()
    {
        // return view('frontend.pages.history');
        return response()->json([
            'status' => true,
            'message' => 'History page API endpoint'
        ]);
    }
    public function export()
    {
        // return view('frontend.pages.export');
        return response()->json([
            'status' => true,
            'message' => 'Export page Api endpoint'
        ]);
    }

    public function blogs()
    {
        // return view('frontend.pages.blogs');
         return response()->json([
            'status' => true,
            'message' => ' Blogs page Api endpoint'
        ]);
    }
}
