<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function showOrders()
    {
        $orders = CartItem::where('user_id', auth()->id())  // Make sure only logged-in user can see their orders
            ->distinct('order_id')  // Ensure we get only unique orders by order_id
            ->get(['order_id']);  // Fetch only order_id column
        // return $orders;
        // return view('frontend.pages.my-order', compact('orders'));
        return response()->json([
            'status' => true,
            'orders' => $orders
        ]);
    }

    private function generateOrderId()
    {
        do {
            $order_id = 'ORD-' . str_pad(random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        } while (CartItem::where('order_id', $order_id)->exists());

        return $order_id;
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $product = Product::find($request->product_id);

        CartItem::create([
            'order_id' => $this->generateOrderId(),
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'product_price' => $product->price,
            'size' => $request->size,
            'quantity' => $request->qty,
            'address_line1' => $user->address_line1,
            'address_line2' => $user->address_line2,
            'city' => $user->city,
            'state' => $user->state,
            'pincode' => $user->pincode,
            'thumbnail' => $product->thumbnail,
            'status' => 'order_pending'
        ]);

        // return redirect()->route('home')->with('success', 'Your Order Placed Successful!');
        return response()->json([
            'status' => true,
            'message' => 'Order placed successfully'
        ]);
    }
}
