@extends('layouts.masterLayout')

@section('title', 'My Cart - Zen X')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Left: Order ID -->
            <h3 class="fw-bold mb-0">Order Details - #{{ $orderDetails->order_id }}</h3>
            <div>
                <span class="fw-semibold me-2">Order Status:</span>
                <span class="badge bg-primary px-3 py-2">{{ ucwords(str_replace('_', ' ', $orderDetails->status)) }}</span>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Products List -->
            <div class="col-lg-8">
                @foreach($orderItems as $item)
                    <div class="card mb-3 shadow-sm">
                        <div class="row g-0 align-items-center">
                            <div class="col-md-3 text-center p-3">
                                <img src="{{ asset('storage/' . $item->thumbnail) }}" class="img-fluid rounded border"
                                    style="height:120px; object-fit:cover;">
                            </div>
                            <div class="col-md-9">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold">{{ $item->product_name }}</h5>
                                    <p class="mb-1 text-muted">SKU: {{ $item->product_sku ?? 'N/A' }}</p>
                                    <p class="mb-1">
                                        <strong>Size:</strong> {{ $item->size ?? 'N/A' }} 
                                        {{-- | --}}
                                        {{-- <strong>Color:</strong> {{ $item->color ?? 'N/A' }} --}}
                                    </p>
                                    <p class="mb-1">
                                        <strong>Quantity:</strong> {{ $item->quantity }}
                                    </p>
                                    <p class="mb-1">
                                        <strong>Price:</strong> ₹{{ number_format($item->product_price, 2) }}
                                    </p>
                                    <p class="mb-0 fw-bold">
                                        Total: ₹{{ number_format($item->product_price * $item->quantity, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Right Column: Order Summary & Shipping -->
            <div class="col-lg-4">
                <!-- Shipping Address Card -->
                <div class="card mb-3 shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">
                        Shipping Address
                    </div>
                    <div class="card-body">
                        <p class="mb-1">{{ $orderDetails->address_line1 }}</p>
                        <p class="mb-1">{{ $orderDetails->address_line2 }}</p>
                        <p class="mb-1">{{ $orderDetails->city }}, {{ $orderDetails->state }} - {{ $orderDetails->pincode }}
                        </p>
                    </div>
                </div>

                <!-- Order Summary Card -->
                <div class="card shadow-sm mb-3">
                    <div class="card-header fw-bold">
                        Order Summary
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Items Total:</span>
                            <span>₹{{ number_format($orderItems->sum(fn($i) => $i->product_price * $i->quantity), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>₹0.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>GST (18%):</span>
                            <span>₹{{ number_format($orderItems->sum(fn($i) => $i->product_price * $i->quantity * 0.18), 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span>
                                ₹{{ number_format($orderItems->sum(fn($i) => $i->product_price * $i->quantity * 1.18), 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection