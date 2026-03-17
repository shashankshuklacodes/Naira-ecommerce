@extends('layouts.masterLayout')

@section('title', 'My Cart - E-Com')

@section('content')
<div class="container py-4">
    <h3>My Orders</h3>

    @if($orders->isEmpty())
        <p>No orders found. Start shopping now!</p>
    @else
        <div class="list-group">
            @foreach($orders as $order)
                <a href="{{ route('orders.details') }}" class="list-group-item list-group-item-action">
                    <strong>Order ID: {{ $order->order_id }}</strong>
                    <span class="float-end">View Details</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
