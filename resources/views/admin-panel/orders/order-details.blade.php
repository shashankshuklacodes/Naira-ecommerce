@extends('adminLayouts.a-masterLayout')

@section('adminContent')

    <style>
        /* White Cards */
        .admin-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            transition: box-shadow 0.2s ease;
        }

        /* Hover effect */
        .admin-card:hover {
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.08);
        }

        /* Header */
        .admin-card-header {
            background: #ffffff;
            padding: 14px 20px;
            font-weight: 600;
            border-bottom: 1px solid #edf2f7;
            font-size: 1.05rem;
        }

        /* Body */
        .admin-card-body {
            padding: 18px 20px;
        }

        /* Status badge */
        .order-status-badge {
            padding: 7px 14px;
            background: #2563eb;
            color: white;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        /* Product Image */
        .product-thumb {
            height: 130px;
            width: 130px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }
    </style>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">

            <!-- PAGE HEADER -->
            <div class="d-flex justify-content-between align-items-center">
                <div class="title pb-20">
                    <h2 class="h3 mb-0">Order Details - #{{ $orderDetails->order_id }}</h2>
                </div>

                <div class="d-flex align-items-center">
                    <span class="fw-semibold mx-2">Order Status: </span>
                    <span class="order-status-badge">
                        {{ ucwords(str_replace('_', ' ', $orderDetails->status)) }}
                    </span>
                </div>
            </div>

            <div class="row">

                <!-- LEFT: PRODUCTS -->
                <div class="col-lg-8">
                    @foreach($orderItems as $item)
                        <div class="admin-card mb-3">

                            <div class="d-flex p-3 align-items-center">

                                <img src="{{ asset('storage/' . $item->thumbnail) }}" class="product-thumb me-3">

                                <div class="flex-grow-1 mx-3">
                                    <h5 class="fw-bold mb-1">{{ $item->product_name }}</h5>
                                    <p class="mb-1 text-muted">SKU: {{ $item->product_sku ?? 'N/A' }}</p>

                                    <p class="mb-1"><strong>Size:</strong> {{ $item->size ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Quantity:</strong> {{ $item->quantity }}</p>
                                    <p class="mb-1"><strong>Price:</strong> ₹{{ number_format($item->product_price, 2) }}</p>

                                    <p class="fw-bold mb-0">
                                        Total: ₹{{ number_format($item->product_price * $item->quantity, 2) }}
                                    </p>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- RIGHT: DETAILS -->
                <div class="col-lg-4">

                    <!-- Shipping Address -->
                    <div class="admin-card mb-3">
                        <div class="admin-card-header bg-primary text-white">
                            Shipping Address
                        </div>
                        <div class="admin-card-body">
                            <p class="mb-1">{{ $orderDetails->address_line1 }}</p>
                            <p class="mb-1">{{ $orderDetails->address_line2 }}</p>
                            <p class="mb-1">{{ $orderDetails->city }}, {{ $orderDetails->state }} -
                                {{ $orderDetails->pincode }}
                            </p>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="admin-card mb-3">
                        <div class="admin-card-header">
                            Order Summary
                        </div>
                        <div class="admin-card-body">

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
                                <span>
                                    ₹{{ number_format($orderItems->sum(fn($i) => $i->product_price * $i->quantity * 0.18), 2) }}
                                </span>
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

                    <!-- ADMIN ACTIONS -->
                    @if (($orderItems->first()->status == 'order_pending') || ($orderItems->first()->status == 'order_shipped'))
                        <div class="admin-card shadow-sm">
                            <div class="admin-card-header">
                                Admin Actions
                            </div>
                            <div class="admin-card-body">
                                @if ($orderItems->first()->status == 'order_pending')
                                    <button id="markShippedButton" class="btn btn-info w-100 mb-2">Mark as Shipped</button>
                                    <button id="cancelButton" class="btn btn-danger w-100">Cancel Order</button>
                                @elseif($orderItems->first()->status == 'order_shipped')
                                    <button class="btn btn-primary w-100 mb-2"><a class="text-decoration-none text-white"
                                            href="{{ route('admin.order.markDelivered', obfuscateId($orderItems->first()->order_id)) }}">Mark
                                            as Delivered</a></button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="shippedModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4" style="overflow:hidden;">
                <div class="modal-header border-0 bg-light py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        Order Shipped Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <form method="POST" action="{{ route('admin.order.markShipped') }}">
                        @csrf
                        <!-- ADDRESS LINE 1 -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Order Shipped Date</label>
                            <input type="date" name="shipping_date" class="form-control" min="{{ now()->toDateString() }}"
                                required>
                            <input type="hidden" name="order_id" value="{{ obfuscateId($orderItems->first()->order_id) }}">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-lg btn-primary rounded-pill px-4">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4" style="overflow:hidden;">
                <div class="modal-header border-0 bg-light py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        Order Cancel Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <form method="POST" action="{{ route('admin.order.markCancel') }}">
                        @csrf
                        <!-- ADDRESS LINE 1 -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Order Cancel Reason</label>
                            <input type="text" name="cancel_reason" class="form-control" min="{{ now()->toDateString() }}"
                                required>
                            <input type="hidden" name="order_id" value="{{ obfuscateId($orderItems->first()->order_id) }}">
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-lg btn-primary rounded-pill px-4">
                                Submit
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const markShippedButton = document.getElementById('markShippedButton');
        const cancelButton = document.getElementById('cancelButton');

        markShippedButton.addEventListener('click', function () {
            new bootstrap.Modal(document.getElementById('shippedModal')).show();
        });

        cancelButton.addEventListener('click', function () {
            new bootstrap.Modal(document.getElementById('cancelModal')).show();
        });
    </script>
@endsection