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
                        <h5 class="mb-0">Shopping Cart</h5>
                        <div class="small-muted">Items in cart: {{ $cart->count() }}</div>
                    </div>

                    {{-- CART EMPTY --}}
                    @if($cart->isEmpty())
                        <div class="p-4 text-center text-muted">
                            Your cart is empty.
                        </div>
                    @endif

                    {{-- CART ITEMS --}}
                    @foreach($cart as $item)
                        <div class="cart-item">

                            <img src="{{ asset('storage/' . $item->thumbnail) }}" class="cart-img" alt="Product">

                            <div class="flex-grow-1">

                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="cart-title">{{ $item->product_name }}</div>
                                        <div class="cart-meta">SKU: {{ $item->product_sku }}</div>

                                        @if($item->size)
                                            <div class="cart-meta">Size: {{ $item->size }}</div>
                                        @endif
                                        @if($item->color)
                                            <div class="cart-meta">Color: {{ $item->color }}</div>
                                        @endif
                                    </div>

                                    <div class="cart-price">₹{{ number_format($item->product_price) }}</div>
                                </div>

                                {{-- UPDATE ROW --}}
                                <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                    class="d-flex align-items-center mt-3">
                                    @csrf

                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" class="qty-box">

                                    <button class="btn btn-sm btn-outline-primary ms-2">Update</button>

                                    <div class="cart-actions ms-2">
                                        <a href="javascript:;" data-id="{{ $item->product_id }}"
                                            class="btn btn-sm btn-outline-danger removeFromCartBtn">Remove</a>
                                    </div>
                                </form>

                            </div>
                        </div>
                    @endforeach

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
                <div class="card card-shadow p-3 mb-3">
                    <h6>Price Details</h6>

                    <div class="d-flex justify-content-between mt-2">
                        <div>Subtotal</div>
                        <div>₹{{ number_format($subtotal) }}</div>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <div>Shipping</div>
                        <div>₹{{ number_format($shipping) }}</div>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <div>GST (18%)</div>
                        <div>₹{{ number_format($gst) }}</div>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <strong>Total</strong>
                        <strong>₹{{ number_format($total) }}</strong>
                    </div>

                    {{-- CHECKOUT BUTTON --}}
                    @php
                        $whatsappNumber = '+918299120617'; // Replace with your WhatsApp number with country code
                        $message = "Hello! I want to place an order:\n\n";

                        foreach ($cart as $item) {
                            $message .= $item->product_name . " (Qty: " . $item->quantity . ")";
                            if ($item->size)
                                $message .= ", Size: " . $item->size;
                            if ($item->color)
                                $message .= ", Color: " . $item->color;
                            $message .= "\n";
                        }

                        $message .= "\nTotal: ₹" . number_format($total);
                        $messageEncoded = urlencode($message);
                    @endphp

                    <div class="d-grid mt-3">
                        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $messageEncoded }}" target="_blank"
                            class="btn btn-success"
                            style="background: #25D366; border: none; font-size: 1.1rem; box-shadow: 0 4px 12px rgba(37,211,102,0.3);">
                            <i class="fab fa-whatsapp me-2"></i>
                            Order On Whatsapp
                        </a>
                    </div>


                    {{-- <div class="d-grid mt-3">
                        <a href="#" class="btn btn-success"
                            style="background: #25D366; border: none; font-size: 1.1rem; box-shadow: 0 4px 12px rgba(37,211,102,0.3);">
                            <i class="fab fa-whatsapp me-2"></i>
                            Order On Whatsapp
                        </a>
                    </div> --}}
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

    <!-- Toast Notification -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100;">
        <div id="toastNotification" class="toast align-items-center text-bg-success border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-semibold"></div>
            </div>
        </div>
    </div>

    <script>
        function setCookie(name, value, days) {
            var expires = "";
            if (days) {
                var date = new Date();
                date.setTime(date.getTime() + days * 24 * 60 * 60 * 1000);
                expires = "; expires=" + date.toUTCString();
            }
            document.cookie = name + "=" + (value || "") + expires + "; path=/";
        }

        function getCookie(name) {
            var nameEQ = name + "=";
            var cookies = document.cookie.split(";");
            for (var i = 0; i < cookies.length; i++) {
                var cookie = cookies[i];
                while (cookie.charAt(0) == " ") {
                    cookie = cookie.substring(1, cookie.length);
                }
                if (cookie.indexOf(nameEQ) == 0) {
                    return cookie.substring(nameEQ.length, cookie.length);
                }
            }
            return null;
        }

        function deleteCookie(name) {
            document.cookie =
                name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        }

        if (getCookie("successCookie") !== null) {
            const toastEl = document.getElementById('toastNotification');
            const toast = new bootstrap.Toast(toastEl, {
                delay: 3000
            });

            document.querySelector('#toastNotification .toast-body').innerText = getCookie("successCookie");

            toast.show();
            deleteCookie("successCookie");
        }

        document.querySelectorAll('.removeFromCartBtn').forEach(btn => {
            btn.onclick = function () {
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';

                const formData = new FormData();
                formData.append('product_id', this.dataset.id);
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route('cart.remove') }}', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                            // toast.show();
                            setCookie("successCookie", 'Product remove form cart successfully!', 1);
                            window.location.reload();
                        } else {
                            alert(data.message || 'Failed!');
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                        }
                    })
                    .catch(() => {
                        alert('Network error!');
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                    });
            };
        });

    </script>

@endsection