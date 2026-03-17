<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $wishlist = Wishlist::with('product')->where('user_id', $user->id)->get();

        // return view('frontend.pages.wishlist', compact('wishlist'));
        return response()->json([
            'status' => true,
            'wishlist' => $wishlist
        ]);
    }



    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $user = auth()->user();
        $productId = $request->product_id;

        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($exists) {
            $exists->delete();
            return response()->json(['added' => false, 'message' => 'Removed from wishlist']);
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $productId
            ]);
            return response()->json(['added' => true, 'message' => 'Added to wishlist']);
        }
    }
}
