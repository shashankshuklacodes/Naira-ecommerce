@extends('layouts.masterLayout')

@section('title', request()->routeIs('product.byInnercategory') ?
    (\App\Models\InnerCategory::find(request()->route('id'))?->name ?? 'Products') . ' - ZEN-X' : 'All Products - ZEN-X')

@section('content')
    {{-- <div class="pt-5 pt-lg-6"></div> --}}

    <!-- Page Header -->
    <section class="bg-light py-4 border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 col-md-9">
                    <h2 class="fw-bold text-dark mb-3">
                        @if (request()->routeIs('product.byInnercategory'))
                            {{ \App\Models\InnerCategory::find(request()->route('id'))?->name ?? 'Products' }}
                        @else
                            All Products
                        @endif
                    </h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" class="text-decoration-none text-muted hover-primary">Home</a>
                            </li>
                            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                                @if (request()->routeIs('product.byInnercategory'))
                                    {{ \App\Models\InnerCategory::find(request()->route('id'))?->name ?? 'Products' }}
                                @else
                                    All Products
                                @endif
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="py-5 bg-white">
        <div class="container">
            @if ($products->count() > 0)
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div
                                class="product-card h-100 position-relative overflow-hidden rounded-4 shadow-sm hover-shadow-lg transition-all border">

                                <!-- ♥ HEART BUTTON (TOP RIGHT LIKE JOCKEY) -->
                                <button class="btn-wishlist" data-productid="{{ $product->id }}">
                                    <i class="wishlist-icon {{ $product->isWishlisted() ? 'fas fa-heart text-danger' : 'far fa-heart text-dark' }}"
                                        style="font-size: 1.45rem;"></i>
                                </button>

                                <!-- Product Link -->
                                <a href="{{ route('product.show', $product->id) }}"
                                    class="text-decoration-none d-block product-link">

                                    <!-- Image -->
                                    <div class="position-relative overflow-hidden bg-light rounded-top-4">
                                        <img src="{{ asset('storage/' . $product->thumbnail) }}" class="img-fluid w-100"
                                            style="height: 260px; object-fit: contain; transition: transform 0.4s ease;"
                                            alt="{{ $product->name }}">

                                        @if ($product->is_new ?? false)
                                            <span
                                                class="badge bg-success position-absolute top-0 start-0 m-2 px-3 py-1 small fw-bold">NEW</span>
                                        @endif
                                        @if ($product->discount_price)
                                            <span
                                                class="badge bg-danger position-absolute top-0 end-0 m-2 px-3 py-1 small fw-bold">SALE</span>
                                        @endif
                                    </div>

                                    <!-- Card Body -->
                                    <div class="p-3 text-center bg-white">
                                        <p class="text-muted small mb-1 text-uppercase tracking-wider">{{ $product->sku }}
                                        </p>

                                        <h6 class="fw-bold text-dark mb-2 line-clamp-2"
                                            style="height: 48px; font-size: 0.95rem;">
                                            {{ Str::limit($product->name, 60) }}
                                        </h6>

                                        <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                                            @if ($product->discount_price)
                                                <span class="text-danger fw-bold fs-5">
                                                    ₹{{ number_format($product->discount_price) }}
                                                </span>
                                                <span class="text-muted text-decoration-line-through small">
                                                    ₹{{ number_format($product->price) }}
                                                </span>
                                            @else
                                                <span class="fw-bold fs-5 text-dark">
                                                    ₹{{ number_format($product->price) }}
                                                </span>
                                            @endif
                                        </div>

                                        <button type="button"
                                            class="btn btn-dark w-100 rounded-pill py-2 addToCartBtn fw-semibold text-uppercase small"
                                            data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                            data-price="{{ $product->discount_price ?? $product->price }}"
                                            data-img="{{ asset('storage/' . $product->thumbnail) }}">
                                            Add to Cart
                                        </button>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach

                </div>
            @else
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="No Products" class="mb-4"
                        style="width: 180px; opacity: 0.6;">
                    <h4 class="text-muted mb-3">No products found in this category</h4>
                    <a href="{{ route('product.index') }}" class="btn btn-outline-dark rounded-pill px-5">Browse All
                        Products</a>
                </div>
            @endif
        </div>
    </section>

    <style>
        .pt-5 {
            padding-top: 3rem !important;
        }

        .pt-lg-6 {
            padding-top: 5rem !important;
        }

        .hover-shadow-lg {
            transition: all 0.3s ease;
        }

        .hover-shadow-lg:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .product-card {
            border: 1px solid #f0f0f0 !important;
            background: #fff;
        }

        .hover-primary:hover {
            color: #0d6efd !important;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            color: #6c757d;
            font-weight: bold;
            padding: 0 10px;
        }

        /* Heart Button Styling */
        .btn-wishlist {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-wishlist:hover {
            transform: scale(1.18);
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3) !important;
        }

        .btn-wishlist:active {
            transform: scale(0.95);
        }

        .btn-wishlist {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.95);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 20;
            cursor: pointer;
            transition: all 0.25s ease-in-out;
        }

        .btn-wishlist:hover {
            transform: scale(1.18);
            box-shadow: 0 12px 30px rgba(220, 53, 69, 0.3);
        }
    </style>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.btn-wishlist').forEach(btn => {

                    btn.addEventListener('click', function(e) {
                            e.preventDefault();
                            e.stopPropagation();

                            const productId = this.dataset.productid;
                            const icon = this.querySelector('.wishlist-icon');

                            @guest
                            window.location.href = "{{ route('login') }}";
                            return;
                        @endguest

                        fetch("{{ route('wishlist.toggle') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Accept": "application/json",
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                product_id: productId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {

                            // LIVE HEART CHANGE
                            if (data.added) {
                                icon.classList.remove("far", "text-dark");
                                icon.classList.add("fas", "text-danger");
                            } else {
                                icon.classList.remove("fas", "text-danger");
                                icon.classList.add("far", "text-dark");
                            }
                        })
                        .catch(err => console.error(err));
                    });

            });

        });
    </script>

@endsection
