<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $cart = CartItem::where('user_id', $userId)
            ->where('status', 'active')
            ->get();

        $saved = CartItem::where('user_id', $userId)
            ->where('status', 'saved')
            ->get();

        // totals calculation
        $subtotal = $cart->sum(fn($i) => $i->product_price * $i->quantity);
        $shipping = $subtotal >= 1000 || $subtotal == 0 ? 0 : 100;
        $gst = round($subtotal * 0.18);
        $total = $subtotal + $shipping + $gst;

        // return view('frontend.pages.my-cart', compact('cart', 'saved', 'subtotal', 'shipping', 'gst', 'total'));
        return response()->json([
            'status' => true,
            'cart_items' => $cart,
            'saved_items' => $saved,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'gst' => $gst,
            'total' => $total
        ]);
    }

    public function order_now($data)
    {
        $product_id = deobfuscateId($data);

        // return $;
        $user = Auth::user();

        $product = Product::find($product_id['product_id']);

        // return $product;

        // totals calculation
        $subtotal = $product->price;
        $shipping = 0;
        $gst = round($subtotal * 0.18);
        $total = $subtotal + $shipping + $gst;

        // return view('frontend.pages.order-now', compact('product', 'subtotal', 'shipping', 'gst', 'total', 'user'));
        return response()->json([
            'status' => true,
            'product' => $product,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'gst' => $gst,
            'total' => $total,
            'user' => $user
        ]);
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|in:S,M,L,XL',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $user = Auth::user();

        // Agar user nahi hai → guest
        if (!$user) {
            return response()->json(['message' => 'Login required!']);
        }

        // Cart me add
        CartItem::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_sku' => $product->sku,
            'product_price' => $product->price,
            'size' => $request->size,
            'quantity' => $request->quantity,
            'address_line1' => $user->address_line1,
            'address_line2' => $user->address_line2,
            'city' => $user->city,
            'state' => $user->state,
            'pincode' => $user->pincode,
            'thumbnail' => $product->thumbnail,
        ]);

        // Order banao
        // $order = Order::create([
        //     'user_id' => $user->id,
        //     'order_number' => 'ORD-' . strtoupper(Str::random(8)),
        //     'total_amount' => $product->price * $request->quantity,
        //     'status' => 'pending',
        // ]);

        // SAFE: Phone ya Email
        // $phone = 'N/A';
        if ($user) {
            $phone = $user->phone ?? ($user->email ?? 'N/A');
        }

        // WhatsApp message
        // $message = "New Order from {$user->name}\n\n";
        // $message .= "Phone: {$phone}\n\n";
        // $message .= "Product: {$product->name}\n";
        // $message .= "Price: ₹" . number_format($product->price, 2) . "\n";
        // $message .= "Quantity: {$request->quantity}\n";
        // if ($request->size)
        //     $message .= "Size: {$request->size}\n";
        // $message .= "Total: ₹" . number_format($order->total_amount, 2) . "\n\n";
        // $message .= "Order Time: " . now()->format('d-m-Y h:i A') . "\n";
        // $message .= "Order #: {$order->order_number}\n\n";
        // $message .= "Please confirm order!";

        // Tera WhatsApp number
        $businessPhone = '918809817527'; // Apna number daal

        // $whatsappUrl = "https://wa.me/{$businessPhone}?text=" . urlencode($message);

        $count = CartItem::where('user_id', $user->id)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Order placed!',
            'count' => $count,
            // 'whatsapp_url' => $whatsappUrl
        ]);
    }

    public function update(Request $req, $id)
    {
        $item = CartItem::where('user_id', Auth::id())->findOrFail($id);

        $item->quantity = max(1, (int) $req->quantity);
        $item->save();

        return back();
    }

    public function removeFromCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json(['message' => 'Login required!']);
        }

        // Cart item delete
        CartItem::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart!',
        ]);
    }
}
