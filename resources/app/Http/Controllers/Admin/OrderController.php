<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function index()
    {
        $orders = CartItem::whereNot('status', 'cart')->orderBy('created_at', 'desc')->get()->groupBy('order_id');
        return view('admin-panel.orders.index', compact('orders'));
    }

    public function showOrderDetails($orderId)
    {
        $orderId = deobfuscateId($orderId);
        $orderItems = CartItem::where('order_id', $orderId)->get();
        $orderDetails = $orderItems->first();
        return view('admin-panel.orders.order-details', compact('orderItems', 'orderDetails'));
    }

    public function markShipped(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'shipping_date' => 'required|date',
            'order_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first());
        }

        $order_id = deobfuscateId($request->order_id);
        $cartItems = CartItem::where('order_id', $order_id)->update(['status' => 'order_shipped', 'shipping_date' => $request->shipping_date]);
        return redirect()->back()->with('success', 'Order Mark Shipped Complete');
    }

    public function markCancel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cancel_reason' => 'required|string',
            'order_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->errors()->first());
        }

        $order_id = deobfuscateId($request->order_id);
        $cartItems = CartItem::where('order_id', $order_id)->update(['status' => 'order_cancel', 'cancel_reason' => $request->cancel_reason]);
        return redirect()->back()->with('success', 'Order Cancel Complete');
    }

    public function markDelivered(Request $request, $order_id)
    {
        $order_id = deobfuscateId($order_id);
        $cartItems = CartItem::where('order_id', $order_id)->update(['status' => 'order_delivered']);
        return redirect()->back()->with('success', 'Order Delivered Complete');
    }
}
