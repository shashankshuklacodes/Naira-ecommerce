@extends('layouts.masterLayout')

@section('title', 'My Cart - Zen X')

@section('content')

    <style>
        .cart-item {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-title {
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 3px;
        }

        .cart-meta {
            font-size: 13px;
            color: #666;
            line-height: 1.3;
        }

        .cart-price {
            font-weight: 700;
            font-size: 18px;
            white-space: nowrap;
        }

        .qty-box {
            width: 60px;
            height: 34px;
            padding-left: 8px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .cart-actions a {
            font-size: 13px;
            margin-right: 12px;
        }

        .saved-card {
            display: flex;
            padding: 15px 0;
            gap: 15px;
            border-bottom: 1px solid #eee;
        }

        .saved-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>

    <div class="container py-4">
        <div class="row gx-4">

            {{-- LEFT CART LIST --}}
            <div class="col-lg-8">

                <div class="card card-shadow p-3 mb-3">
                    <div class="d-flex justify-content-between mb-3">
                        <h5 class="mb-0">Order Details</h5>
                    </div>

                    {{-- CART ITEMS --}}
                    <div class="cart-item">

                        <img src="{{ asset('storage/' . $product->thumbnail) }}" class="cart-img" alt="Product">

                        <div class="flex-grow-1">

                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="cart-title">{{ $product->name }}</div>
                                    <div class="cart-meta">SKU: {{ $product->sku }}</div>

                                    @if($product->sizes)
                                        <div>
                                            <label class="fw-semibold mb-2 d-block" style="color: #333; font-size: 1rem;">Select
                                                Size</label>
                                            <div class="d-flex gap-2 flex-wrap">
                                                @foreach (json_decode($product->sizes, true) as $size)
                                                    <button type="button" class="size-btn px-4 py-2 border rounded-pill fw-semibold"
                                                        style="border: 2px solid #ddd; background: white; transition: all 0.3s;"
                                                        data-size="{{ $size }}">
                                                        {{ strtoupper($size) }}
                                                    </button>
                                                @endforeach
                                            </div>
                                            <small class="text-danger d-block mt-1" id="sizeError"
                                                style="font-size: 0.8rem;"></small>
                                        </div>
                                    @endif
                                    <div class="mb-4">
                                        <label class="fw-semibold mb-2 d-block"
                                            style="color: #333; font-size: 1rem;">Quantity</label>
                                        <div class="quantity-selector d-flex align-items-center border rounded-pill"
                                            style="width: 140px; height: 48px; background: white; border: 2px solid #ddd;">
                                            <button type="button" class="btn btn-light rounded-0 border-end qty-btn"
                                                id="decreaseQty" style="width: 48px; height: 44px;">
                                                <i class="fas fa-minus" style="font-size: 1rem;"></i>
                                            </button>
                                            <input type="text" class="form-control text-center border-0 fw-bold qty-input"
                                                id="quantity" value="1" readonly style="font-size: 1.2rem; width: 44px;">
                                            <button type="button" class="btn btn-light rounded-0 border-start qty-btn"
                                                id="increaseQty" style="width: 48px; height: 44px;">
                                                <i class="fas fa-plus" style="font-size: 1rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="cart-price">₹{{ number_format($product->price) }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- BUTTON ROW --}}
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDEBAR --}}
            <div class="col-lg-4">
                {{-- SHIPPING ADDRESS SECTION --}}
                <div class="card card-shadow p-3 mb-3">

                    <h6 class="mb-2">Shipping Address</h6>

                    @if($user->address_line1 ?? false)
                        <div class="p-3 border rounded mb-2" style="background: #f8f9fa;">
                            <strong>{{ $user->name }}</strong><br>
                            {{ $user->address_line1 }}<br>
                            @if($user->address_line2)
                                {{ $user->address_line2 }}<br>
                            @endif
                            {{ $user->city }}, {{ $user->state }} - {{ $user->pincode }}<br>
                            <strong>Phone:</strong> {{ $user->mobile_number }}
                        </div>

                        <a href="#" id="addNewAddress" class="btn btn-outline-primary btn-sm">
                            Change Address
                        </a>
                    @else
                        <div class="text-muted mb-2">No address added yet.</div>
                        <a href="javascript:;" id="addNewAddress" class="btn btn-primary btn-sm">
                            + Add Address
                        </a>
                    @endif
                </div>

                <div class="card card-shadow p-3 mb-3">
                    <h6>Price Details</h6>

                    <div class="d-flex justify-content-between mt-2">
                        <div>Subtotal</div>
                        <div class="cart-price">₹{{ number_format($subtotal) }}</div>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <div>Shipping</div>
                        <div>₹{{ number_format($shipping) }}</div>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <div>GST (18%)</div>
                        <div id="gst-price">₹{{ number_format($gst) }}</div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total</strong>
                        <strong id="grand-total">₹{{ number_format($total) }}</strong>
                    </div>

                    {{-- PAYMENT OPTIONS --}}
                    <div class="mt-3">
                        <h6 class="mb-2">Payment Method</h6>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked>
                            <label class="form-check-label" for="cod">
                                Cash on Delivery (COD)
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="online" value="online"
                                disabled>
                            <label class="form-check-label" for="online">
                                Online Payment
                            </label>
                        </div>
                    </div>

                    <form action="{{ route('orders.store') }}" method="post" id="checkout-form">
                        @csrf
                        <div class="d-grid mt-3">
                            <input type="hidden" name="qty" value="1" id="updated-quantity">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="size" id="selectedSize">
                            <button class="btn btn-success"
                                style="background: #ec3042; border: none; font-size: 1.1rem; box-shadow: 0 4px 12px #ec304278;">
                                <i class="fas fa-shopping-bag me-2"></i>
                                Checkout
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card card-shadow p-3">
                    <h6 class="mb-2">Need help?</h6>
                    <div class="small-muted">
                        Contact support or read our return policy.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="modal fade" id="addAddress" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4" style="overflow:hidden;">
                <div class="modal-header border-0 bg-light py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        Add New Address
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <form method="POST" action="{{ route('address.store') }}">
                        @csrf
                        <!-- ADDRESS LINE 1 -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address Line 1</label>
                            <input type="text" name="address_line1" class="form-control" placeholder="House No, Street"
                                required>
                        </div>

                        <!-- ADDRESS LINE 2 -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Address Line 2 (Optional)</label>
                            <input type="text" name="address_line2" class="form-control"
                                placeholder="Apartment, Building etc.">
                        </div>

                        <!-- CITY -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>

                        <!-- STATE -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">State</label>
                            <input type="text" name="state" class="form-control" required>
                        </div>

                        <!-- PINCODE -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pincode</label>
                            <input type="text" name="pincode" class="form-control" required maxlength="6">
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

    <style>
        .size-btn {
            min-width: 50px;
            transition: all 0.3s ease;
        }

        .size-btn:hover,
        .size-btn.active {
            background-color: #007bff !important;
            color: white !important;
            border-color: #007bff !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
        }
    </style>

    <script>
        const grandTotal = document.getElementById('grand-total');
        const qtyInput = document.getElementById('quantity');
        const updatedQuantity = document.getElementById('updated-quantity');
        const gstPrice = document.getElementById('gst-price');   // Make sure this exists
        const cartPrice = document.querySelectorAll('.cart-price');  // prices list
        const basePrice = parseFloat({{ $product->price }});  // Make sure basePrice exists

        const addNewAddress = document.getElementById('addNewAddress');
        const selectedSize = document.getElementById('selectedSize');
        const checkoutForm = document.getElementById('checkout-form');

        checkoutForm.addEventListener('submit', function (e) {
            e.preventDefault();

            if (selectedSize.value == '') {
                document.getElementById('sizeError').innerText = 'Please select size';
                return;
            }

            checkoutForm.submit();
        });

        addNewAddress.addEventListener('click', function () {
            new bootstrap.Modal(document.getElementById('addAddress')).show();
        });

        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.onclick = function () {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                selectedSize.value = this.dataset.size;
                document.getElementById('sizeError').innerText = '';
            };
        });

        function updatePrice() {
            const qty = parseInt(qtyInput.value) || 1;

            // console.log(qty);
            updatedQuantity.value = qty;

            // Base total
            const baseTotal = basePrice * qty;

            // GST 18%
            const gst = baseTotal * 0.18;

            // Grand Total
            const finalTotal = baseTotal + gst;

            // Update product price everywhere
            cartPrice.forEach(e => {
                e.innerText = '₹' + baseTotal.toFixed(2);
            });

            // Update GST price
            gstPrice.innerText = '₹' + gst.toFixed(2);

            // Update Grand Total
            grandTotal.innerText = '₹' + finalTotal.toFixed(2);
        }

        // Quantity
        document.getElementById('decreaseQty').onclick = () => {
            let q = parseInt(qtyInput.value);
            if (q > 1) { qtyInput.value = q - 1; updatePrice(); }
        };
        document.getElementById('increaseQty').onclick = () => {
            let q = parseInt(qtyInput.value);
            if (q < 999) { qtyInput.value = q + 1; updatePrice(); }
        };

    </script>

@endsection