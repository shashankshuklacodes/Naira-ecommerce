@extends('layouts.masterLayout')

@section('title', 'My Wishlist - E-Com')

@section('content')
    <div class="container py-5">

        <h1 class="fw-bold mb-4 mt-5">❤️ My Wishlist</h1>


        @if ($wishlist->count() > 0)
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-4">

                @foreach ($wishlist as $item)
                    @php $product = $item->product; @endphp

                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-4">

                            <!-- Product Image -->
                            <a href="{{ route('product.show', $product->id) }}">
                                <img src="{{ asset('storage/' . $product->thumbnail) }}" class="card-img-top p-3"
                                    style="height: 230px; object-fit: contain;">
                            </a>

                            <div class="card-body text-center">

                                <h6 class="fw-bold">{{ $product->name }}</h6>

                                <p class="text-muted small">
                                    ₹{{ number_format($product->discount_price ?? $product->price) }}</p>

                                <button class="btn btn-dark w-100 rounded-pill mb-2 addToCartBtn"
                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                    data-price="{{ $product->discount_price ?? $product->price }}"
                                    data-img="{{ asset('storage/' . $product->thumbnail) }}">
                                    Add to Cart
                                </button>

                                <!-- Remove from wishlist -->
                                <button class="btn btn-outline-danger w-100 rounded-pill removeWishlistBtn"
                                    data-id="{{ $product->id }}">
                                    Remove ❤️
                                </button>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        @else
            <div class="text-center py-5">
                <h4 class="text-muted">Your wishlist is empty</h4>
                <a href="{{ route('product.index') }}" class="btn btn-dark rounded-pill px-4 mt-3">
                    Browse Products
                </a>
            </div>
        @endif

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // REMOVE FROM WISHLIST DIRECT
            document.querySelectorAll('.removeWishlistBtn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productId = this.dataset.id;

                    fetch("{{ route('wishlist.toggle') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify({
                                product_id: productId
                            })
                        })
                        .then(r => r.json())
                        .then(() => location.reload()); // page refresh after removing
                });
            });

        });
    </script>

@endsection
