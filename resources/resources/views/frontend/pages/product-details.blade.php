@extends('layouts.masterLayout')
@section('title', $product->name)
@section('content')
    <div class="container py-5">
        <div class="row g-4">
            <!-- Thumbnails (Left) -->
            <div class="col-md-2 order-md-1 order-2">
                <div class="thumbnails sticky-top" style="top: 20px;">
                    @php
                        $images = $product->images ? json_decode($product->images, true) : [];
                        $mainImage = $images[0] ?? ($product->thumbnail ?? 'default.jpg');
                    @endphp

                    @foreach ($images as $index => $img)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $img) }}"
                                class="img-thumbnail thumbnail-img rounded-2 {{ $index === 0 ? 'active-thumb' : '' }}"
                                alt="Thumbnail"
                                style="width: 70px; height: 70px; object-fit: cover; border: 2px solid transparent; transition: all 0.3s;"
                                onclick="changeMainImage('{{ asset('storage/' . $img) }}', this)">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Main Image -->
            <div class="col-md-6 order-md-2 order-1">
                <div class="main-image-container position-relative">
                    <img src="{{ asset('storage/' . $mainImage) }}" id="mainProductImage"
                        class="img-fluid rounded-3 shadow-sm w-100" alt="{{ $product->name }}"
                        style="max-height: 500px; object-fit: contain; background: #f8f9fa; padding: 20px;">
                </div>
            </div>

            <!-- Product Details -->
            <div class="col-md-4 order-md-3 order-3">
                <h1 class="fw-bold mb-2" style="font-size: 2rem; color: #333;">{{ $product->name }}</h1>
                <p class="text-muted mb-3" style="font-size: 0.9rem;">#{{ $product->sku }}</p>

                <!-- Live Price -->
                <div class="price-section mb-4">
                    <h2 class="fw-bold text-primary mb-1" id="livePrice" style="font-size: 2.5rem; color: #007bff;">
                        ₹{{ number_format($product->price, 2) }}
                    </h2>
                    <small class="text-muted" id="originalPrice"
                        style="text-decoration: line-through; display: none;"></small>
                </div>

                <!-- Description -->
                @if ($product->description)
                    <div class="mb-4">
                        <p class="text-secondary" style="line-height: 1.6; font-size: 1rem;">
                            {!! nl2br(e($product->description)) !!}
                        </p>
                    </div>
                @endif

                <!-- Size Selection -->
                @if ($product->sizes)
                    @php $sizes = json_decode($product->sizes, true); @endphp
                    <div class="mb-4">
                        <label class="fw-semibold mb-2 d-block" style="color: #333; font-size: 1rem;">Select Size</label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach ($sizes as $size)
                                <button type="button" class="size-btn px-4 py-2 border rounded-pill fw-semibold"
                                    style="border: 2px solid #ddd; background: white; transition: all 0.3s;"
                                    data-size="{{ $size }}">
                                    {{ strtoupper($size) }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" id="selectedSize">
                        <small class="text-danger d-block mt-1" id="sizeError" style="font-size: 0.8rem;"></small>
                    </div>
                @endif

                <!-- Quantity Selector -->
                <div class="mb-4">
                    <label class="fw-semibold mb-2 d-block" style="color: #333; font-size: 1rem;">Quantity</label>
                    <div class="quantity-selector d-flex align-items-center border rounded-pill"
                        style="width: 140px; height: 48px; background: white; border: 2px solid #ddd;">
                        <button type="button" class="btn btn-light rounded-0 border-end qty-btn" id="decreaseQty"
                            style="width: 48px; height: 44px;">
                            <i class="fas fa-minus" style="font-size: 1rem;"></i>
                        </button>
                        <input type="text" class="form-control text-center border-0 fw-bold qty-input" id="quantity"
                            value="1" readonly style="font-size: 1.2rem; width: 44px;">
                        <button type="button" class="btn btn-light rounded-0 border-start qty-btn" id="increaseQty"
                            style="width: 48px; height: 44px;">
                            <i class="fas fa-plus" style="font-size: 1rem;"></i>
                        </button>
                    </div>
                </div>

                <!-- Add to Cart Button -->
                @if (auth()->check() && $product->isOrdered())
                    <button type="submit" data-id="{{ $product->id }}"
                        class="btn btn-dark w-100 py-2 mb-3 fw-semibold rounded-pill removeFromCartBtn">
                        <i class="fas fa-trash-alt me-2"></i>
                        Remove From Cart
                    </button>
                @else
                    <button type="submit" data-id="{{ $product->id }}"
                        class="btn btn-dark w-100 py-2 mb-3 fw-semibold rounded-pill addToCartBtn">
                        <a href="{{ auth()->check() ? 'javascript:;' : route('login') }}" class="text-decoration-none text-white">
                            <i class="fas fa-shopping-cart me-2"></i>
                            Add to Cart
                        </a>
                    </button>
                @endif
                <button type="button" class="btn btn-success w-100 py-3 rounded-pill fw-bold mb-3"
                    style="background: #ec3042; border: none; font-size: 1.1rem; box-shadow: 0 4px 12px #ec304278;">
                    <a href="{{ auth()->check() ? route('cart.order_now', obfuscateId(['product_id' => $product->id])) : route('login') }}" class="text-decoration-none text-white"><i class="fas fa-shopping-bag me-2"></i>Order
                        Now</a>
                </button>
            </div>
        </div>

        <!-- Product Full Description Section -->
        <div class="container my-5">
            <div class="p-4 rounded-4 shadow-sm" style="background: #ffffff; border: 1px solid #e9ecef;">
                <h3 class="fw-bold mb-3" style="color:#333;">Product Description</h3>

                <div class="text-secondary" style="line-height: 1.7; font-size: 1rem;">
                    {!! $product->long_description ? $product->long_description : nl2br(e($product->description)) !!}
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

    <!-- CSS -->
    <style>
        .thumbnail-img {
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        .thumbnail-img:hover,
        .active-thumb {
            opacity: 1;
            border-color: #007bff !important;
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(0, 123, 255, 0.2);
        }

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

        .qty-btn {
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background-color: #e9ecef !important;
            transform: scale(1.05);
        }

        .addToCartBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 211, 102, 0.4) !important;
        }

        .main-image-container {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e9ecef;
        }
    </style>

    <!-- JavaScript -->
    <script>
        const basePrice = {{ $product->price }};
        const priceEl = document.getElementById('livePrice');
        const qtyInput = document.getElementById('quantity');

        function updatePrice() {
            const qty = parseInt(qtyInput.value) || 1;
            priceEl.innerText = '₹' + (basePrice * qty).toFixed(2);
        }

        // Quantity
        document.getElementById('decreaseQty').onclick = () => {
            let q = parseInt(qtyInput.value);
            if (q > 1) { qtyInput.value = q - 1; updatePrice(); }
        };
        document.getElementById('increaseQty').onclick = () => {
            let q = parseInt(qtyInput.value);
            if (q < {{ $product->stock ?? 999 }}) { qtyInput.value = q + 1; updatePrice(); }
        };

        // Size
        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.onclick = function () {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('selectedSize').value = this.dataset.size;
                document.getElementById('sizeError').innerText = '';
            };
        });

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


        // Add to Cart → WhatsApp (Index jaisa)
        document.querySelectorAll('.addToCartBtn').forEach(btn => {
            btn.onclick = function () {
                const sizeRequired = {!! $product->sizes ? 'true' : 'false' !!};
                const selectedSize = document.getElementById('selectedSize')?.value || '';
                const qty = parseInt(qtyInput.value) || 1;

                if (sizeRequired && !selectedSize) {
                    document.getElementById('sizeError').innerText = 'Please select a size.';
                    return;
                }

                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Sending...';

                const formData = new FormData();
                formData.append('product_id', this.dataset.id);
                formData.append('size', selectedSize);
                formData.append('quantity', qty);
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route('cart.add') }}', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            if (this.dataset.name) {
                                window.location.href = data.whatsapp_url;
                            } else {
                                btn.innerHTML = originalText;
                                btn.disabled = false;
                                // toast.show();
                                setCookie("successCookie", 'Product added to cart successfully!', 1);
                                window.location.reload();
                            }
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


        // Image change
        function changeMainImage(src, el) {
            document.getElementById('mainProductImage').src = src;
            document.querySelectorAll('.thumbnail-img').forEach(img => img.classList.remove('active-thumb'));
            el.classList.add('active-thumb');
        }

        updatePrice();
    </script>
@endsection