@extends('layouts.masterLayout')

@section('title', 'Your Orders')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4">Your Orders</h2>
        @foreach ($orders as $order)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Order #{{ $order->order_number }}</h5>
                    <p class="card-text">Total: ₹{{ number_format($order->total_amount, 2) }}</p>
                    <p class="card-text">Status: {{ ucfirst($order->status) }}</p>
                    <a href="#" class="btn btn-primary">View Details</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
