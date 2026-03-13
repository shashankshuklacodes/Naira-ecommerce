@extends('layouts.masterLayout')

@section('title', 'Home - Zen-X')

@section('content')
    @php $slides = \App\Models\Slider::getSlides(); @endphp
    <!-- slider -->
    <section class="banner-section">
        <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @foreach ($slides as $index => $slide)
                    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="{{ $index }}"
                        class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}"></button>
                @endforeach
            </div>

            <div class="carousel-inner">
                @foreach ($slides as $index => $slide)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $slide['image']) }}" class="d-block w-100 img-fluid"
                            style="max-height:600px; object-fit:cover;" alt="{{ $slide['title'] }}">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
                            <h5>{{ $slide['title'] }}</h5>
                            <p>{{ $slide['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>

    @php $section = \App\Models\OnTrendPick::getData(); @endphp
    <!-- On-Trend Picks -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="text-center display-5 fw-bold text-uppercase mb-2">{{ $section->heading }}</h2>
            <p class="text-center text-muted mb-5">{{ $section->subheading }}</p>

            <div class="row g-4">
                @foreach ($section->cards ?? [] as $card)
                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="{{ $card['button_url'] ?? '#' }}" class="text-decoration-none">
                            <div class="position-relative overflow-hidden" style="height: 500px; border-radius: 10px;">
                                <img src="{{ $card['image'] ? asset('storage/' . $card['image']) : asset('images/placeholder.jpg') }}"
                                    class="w-100 h-100" style="object-fit: cover;" alt="{{ $card['title'] }}">
                                <div class="position-absolute bottom-0 start-0 end-0 p-4 text-white"
                                    style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                                    <h3 class="h5 fw-bold text-uppercase mb-1">{{ $card['title'] }}</h3>
                                    <p class="small mb-2">{{ $card['subtitle'] }}</p>
                                    <button class="btn btn-light btn-sm rounded-pill px-4">
                                        {{ $card['button_text'] }}
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @php $menSection = \App\Models\MenSection::getData(); @endphp
    <!-- MEN SECTION -->
    <section class="py-5">
        <div class="container-fluid">
            <div class="row align-items-center g-4">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="position-relative overflow-hidden rounded-4 shadow-sm">
                        <img src="{{ $menSection->banner_image ? asset('storage/' . $menSection->banner_image) : asset('images/handsome-tourist-sunglasses-straw-hat-looking-aside-smiling-pleased-exploring-sighsteeing.jpg') }}"
                            alt="Men Banner" class="img-fluid w-100"
                            style="height:460px; object-fit:cover; filter:brightness(0.8);">
                        <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                            <h3 class="fw-bold mb-2">{{ $menSection->banner_title }}</h3>
                            <p class="small mb-3">{{ $menSection->banner_subtitle }}</p>
                            <a href="{{ $menSection->banner_button_url }}"
                                class="btn btn-light btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                {{ $menSection->banner_button_text }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h3 class="fw-bold text-uppercase mb-0">{{ $menSection->section_title }}</h3>
                        <div class="text-end">
                            <div class="category-toggle d-inline-flex p-1 border border-dark rounded-0">
                                <!-- MEN BUTTON -->
                                <button class="btn fw-semibold px-4 py-2" style="background-color: {{ $menSection->active_tab == 'Men' ? '#747171' : 'transparent' }};
                                            color: {{ $menSection->active_tab == 'Men' ? 'white' : 'black' }};
                                            border-radius: 7px;">
                                    Men
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-4">
                        @foreach ($menBestSellers as $product)
                            <div class="col-md-4 col-sm-6 col-6">
                                <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
                                    <div class="card border-0 shadow-sm rounded-4 h-100 clickable-card">
                                        <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                            class="card-img-top rounded-top-4" style="height:380px; object-fit:contain;"
                                            alt="{{ $product->name }}">
                                        <div class="card-body text-center">
                                            <h6 class="text-muted mb-1">#{{ $product->sku }}</h6>
                                            <p class="mb-2 fw-semibold">{{ $product->name }}</p>
                                            <h6 class="fw-bold mb-3">₹{{ number_format($product->price, 2) }}</h6>
                                            @if (auth()->check() && $product->isOrdered())
                                                <button type="button" data-id="{{ $product->id }}"
                                                    class="btn btn-dark w-100 fw-semibold rounded-3 removeFromCartBtn">
                                                    REMOVE FROM CART
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-dark w-100 fw-semibold rounded-3 addToCartBtn"
                                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                                    data-price="{{ $product->price }}"
                                                    data-img="{{ asset('storage/' . $product->thumbnail) }}">
                                                    ADD TO CART
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ALL MEN PRODUCTS -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="fw-bold text-uppercase mb-4">All Men Collection</h2>
            <div class="row g-4">
                @forelse ($allMenProducts as $product)
                    <div class="col-md-3 col-sm-6 col-6">
                        <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
                            <div
                                class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative h-100 clickable-card">
                                <img src="{{ asset('storage/' . $product->thumbnail) }}" class="card-img-top"
                                    style="height:280px; object-fit:contain;" alt="{{ $product->name }}">
                                <div class="card-body text-center">
                                    <h6 class="text-muted mb-1">#{{ $product->sku }}</h6>
                                    <p class="fw-semibold small mb-2">{{ $product->name }}</p>
                                    <h6 class="fw-bold mb-3">₹{{ number_format($product->price, 2) }}</h6>
                                    @if (auth()->check() && $product->isOrdered())
                                        <button type="button" data-id="{{ $product->id }}"
                                            class="btn btn-dark w-100 fw-semibold rounded-3 removeFromCartBtn">
                                            REMOVE FROM CART
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-dark w-100 fw-semibold rounded-3 addToCartBtn"
                                            data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-img="{{ asset('storage/' . $product->thumbnail) }}">
                                            ADD TO CART
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-center text-muted">No Men products available.</p>
                @endforelse
            </div>
        </div>
    </section>

    @php $womenSection = \App\Models\WomenSection::getData(); @endphp
    <!-- WOMEN SECTION -->
    <section class="py-5 bg-light">
        <div class="container-fluid">
            <div class="row align-items-center g-4">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <div class="position-relative overflow-hidden rounded-4 shadow-sm">
                        <img src="{{ $womenSection->banner_image ? asset('storage/' . $womenSection->banner_image) : asset('images/women_banner.jpg') }}"
                            alt="Women Banner" class="img-fluid w-100"
                            style="height:460px; object-fit:cover; filter:brightness(0.8);">
                        <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                            <h3 class="fw-bold mb-2">{{ $womenSection->banner_title }}</h3>
                            <p class="small mb-3">{{ $womenSection->banner_subtitle }}</p>
                            <a href="{{ $womenSection->banner_button_url }}"
                                class="btn btn-light btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm">
                                {{ $womenSection->banner_button_text }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <h3 class="fw-bold text-uppercase mb-0">{{ $womenSection->section_title }}</h3>
                        <div class="text-end">
                            <div class="category-toggle d-inline-flex p-1 border border-dark rounded-0">
                                <button class="btn fw-semibold px-4 py-2" style="background-color: {{ $womenSection->active_tab == 'Men' ? '#747171' : 'transparent' }};
                                                                                            color: {{ $womenSection->active_tab == 'Men' ? 'white' : 'black' }};
                                                                                            border-radius: 7px;">
                                    Women
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-4">
                        @foreach ($womenBestSellers as $product)
                            <div class="col-md-4 col-sm-6 col-6">
                                <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
                                    <div class="card border-0 shadow-sm rounded-4 h-100 clickable-card">
                                        <img src="{{ asset('storage/' . $product->thumbnail) }}"
                                            class="card-img-top rounded-top-4" style="height:280px; object-fit:contain;"
                                            alt="{{ $product->name }}">
                                        <div class="card-body text-center">
                                            <h6 class="text-muted mb-1">#{{ $product->sku }}</h6>
                                            <p class="mb-2 fw-semibold">{{ $product->name }}</p>
                                            <h6 class="fw-bold mb-3">₹{{ number_format($product->price, 2) }}</h6>
                                            @if (auth()->check() && $product->isOrdered())
                                                <button type="button" data-id="{{ $product->id }}"
                                                    class="btn btn-dark w-100 fw-semibold rounded-3 removeFromCartBtn">
                                                    REMOVE FROM CART
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-dark w-100 fw-semibold rounded-3 addToCartBtn"
                                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                                    data-price="{{ $product->price }}"
                                                    data-img="{{ asset('storage/' . $product->thumbnail) }}">
                                                    ADD TO CART
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ALL WOMEN PRODUCTS -->
    <section class="py-5 bg-white">
        <div class="container">
            <h2 class="fw-bold text-uppercase mb-4">All Women Collection</h2>
            <div class="row g-4">
                @forelse ($allWomenProducts as $product)
                    <div class="col-md-3 col-sm-6 col-6">
                        <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark">
                            <div
                                class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative h-100 clickable-card">
                                <img src="{{ asset('storage/' . $product->thumbnail) }}" class="card-img-top"
                                    style="height:280px; object-fit:contain;" alt="{{ $product->name }}">
                                <div class="card-body text-center">
                                    <h6 class="text-muted mb-1">#{{ $product->sku }}</h6>
                                    <p class="fw-semibold small mb-2">{{ $product->name }}</p>
                                    <h6 class="fw-bold mb-3">₹{{ number_format($product->price, 2) }}</h6>
                                    @if (auth()->check() && $product->isOrdered())
                                        <button type="button" data-id="{{ $product->id }}"
                                            class="btn btn-dark w-100 fw-semibold rounded-3 removeFromCartBtn">
                                            REMOVE FROM CART
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-dark w-100 fw-semibold rounded-3 addToCartBtn"
                                            data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-img="{{ asset('storage/' . $product->thumbnail) }}">
                                            ADD TO CART
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-center text-muted">No Women products available.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Add to Cart Modal -->
    <div class="modal fade" id="addToCartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4" style="overflow:hidden;">
                <div class="modal-header border-0 bg-light py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        Choose Size & Quantity
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center mb-4 p-2 rounded-3 bg-light">
                        <img id="modalImage" src="" alt="Product" class="rounded-3 me-3 border"
                            style="width:80px; height:80px; object-fit:cover;">
                        <div>
                            <h6 id="modalName" class="fw-semibold mb-1 text-capitalize"></h6>
                            <h6 id="modalPrice" class="text-success fw-bold mb-0"></h6>
                        </div>
                    </div>

                    <form id="addToCartForm">
                        @csrf
                        <input type="hidden" name="product_id" id="modalProductId">

                        <div class="mb-4">
                            <label class="fw-semibold mb-2 text-dark">Select Size <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-secondary rounded-pill size-btn px-4 py-2"
                                    data-size="S">S</button>
                                <button type="button" class="btn btn-outline-secondary rounded-pill size-btn px-4 py-2"
                                    data-size="M">M</button>
                                <button type="button" class="btn btn-outline-secondary rounded-pill size-btn px-4 py-2"
                                    data-size="L">L</button>
                                <button type="button" class="btn btn-outline-secondary rounded-pill size-btn px-4 py-2"
                                    data-size="XL">XL</button>
                            </div>
                            <input type="hidden" name="size" id="selectedSize">
                            <div id="sizeError" class="text-danger small mt-2"></div>
                        </div>

                        <div class="mb-4">
                            <label class="fw-semibold mb-2 text-dark">Quantity</label>
                            <div class="d-flex align-items-center border rounded-pill overflow-hidden" style="width:150px;">
                                <button type="button" class="btn btn-light flex-fill" id="decreaseQty">−</button>
                                <input type="text" class="form-control text-center border-0" name="quantity" id="quantity"
                                    value="1" readonly>
                                <button type="button" class="btn btn-light flex-fill" id="increaseQty">+</button>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit"
                                class="btn btn-dark px-5 py-2 fw-semibold rounded-pill d-inline-flex align-items-center justify-content-center gap-2"
                                style="min-width:220px;">
                                ADD TO CART
                            </button>
                        </div>
                    </form>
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
        .clickable-card {
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .clickable-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }
    </style>

    <!-- JavaScript -->
    <script>
        // Open modal only on Add to Cart button
        document.querySelectorAll('.addToCartBtn').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const name = this.dataset.name;
                const price = parseFloat(this.dataset.price);
                const img = this.dataset.img;
                const id = this.dataset.id;

                document.getElementById('modalName').innerText = name;
                document.getElementById('modalPrice').innerText = '₹' + price.toFixed(2);
                document.getElementById('modalPrice').dataset.price = price;
                document.getElementById('modalImage').src = img;
                document.getElementById('modalProductId').value = id;
                document.getElementById('quantity').value = 1;
                document.getElementById('selectedSize').value = '';
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('btn-dark',
                    'text-white'));
                document.getElementById('sizeError').innerText = '';

                new bootstrap.Modal(document.getElementById('addToCartModal')).show();
            });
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

        // Size selection
        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('btn-dark',
                    'text-white'));
                this.classList.add('btn-dark', 'text-white');
                document.getElementById('selectedSize').value = this.dataset.size;
                document.getElementById('sizeError').innerText = '';
            });
        });

        // Quantity controls
        const qtyInput = document.getElementById('quantity');
        const priceEl = document.getElementById('modalPrice');

        function updateTotal() {
            const basePrice = parseFloat(priceEl.dataset.price);
            const qty = parseInt(qtyInput.value);
            const total = basePrice * qty;
            priceEl.innerText = '₹' + total.toFixed(2);
        }

        document.getElementById('decreaseQty').onclick = () => {
            let q = parseInt(qtyInput.value);
            if (q > 1) {
                qtyInput.value = q - 1;
                updateTotal();
            }
        };

        document.getElementById('increaseQty').onclick = () => {
            qtyInput.value = parseInt(qtyInput.value) + 1;
            updateTotal();
        };

        // Form submit
        document.getElementById('addToCartForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const size = document.getElementById('selectedSize').value;
            const btn = this.querySelector('button[type="submit"]');
            // const toastEl = document.getElementById('toastNotification');
            // const toast = new bootstrap.Toast(toastEl, {
            //     delay: 3000
            // });

            if (!size) {
                document.getElementById('sizeError').innerText = 'Please select a size.';
                return;
            }

            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span> Adding...`;

            fetch('{{ route('cart.add') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: new FormData(this)
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        btn.innerHTML = `Added!`;
                        setTimeout(() => {
                            bootstrap.Modal.getInstance(document.getElementById('addToCartModal'))
                                .hide();
                            btn.innerHTML = `Add to Cart`;
                            btn.disabled = false;
                            setCookie("successCookie", 'Product add to cart successfully!', 1);
                            window.location.reload();
                        }, 800);
                    } else {
                        document.getElementById('sizeError').innerText = data.message ||
                            'Error adding product.';
                        btn.innerHTML = `Add to Cart`;
                        btn.disabled = false;
                    }
                })
                .catch(() => {
                    document.getElementById('sizeError').innerText = 'Something went wrong!';
                    btn.disabled = false;
                    btn.innerHTML = `Add to Cart`;
                });
        });
    </script>

    <script>
        // document.querySelectorAll('.addToCartBtn').forEach(btn => {
        //     btn.addEventListener('click', function() {
        //         const form = document.getElementById('addToCartForm');
        //         const btn = this;
        //         btn.disabled = true;
        //         btn.innerHTML = 'Adding...';

        //         fetch('{{ route('cart.add') }}', {
        //                 method: 'POST',
        //                 body: new FormData(form)
        //             })
        //             .then(res => res.json())
        //             .then(data => {
        //                 if (data.success) {
        //                     window.location.href = data.whatsapp_url; // Redirect to WhatsApp
        //                 }
        //                 btn.disabled = false;
        //                 btn.innerHTML = 'Add to Cart';
        //             });
        //     });
        // });
    </script>

@endsection