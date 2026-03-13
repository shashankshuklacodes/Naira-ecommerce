@extends('layouts.masterLayout')

@section('title', 'Blogs - Zen-X')

@section('content')

    <!-- Breadcrumb Section -->
    <div class="py-2 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Blogs</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Banner Slider -->
    <section class="py-3">
        <div class="container">
            <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">

                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"
                        aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"
                        aria-label="Slide 2"></button>
                    {{-- <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"
                        aria-label="Slide 3"></button> --}}
                </div>

                <div class="carousel-inner rounded-3 shadow">
                    <div class="carousel-item active">
                        <img src="{{ asset('images/banner_02_desktop-Magic_Undercup_Bra.webp') }}" class="d-block w-100"
                            alt="Banner 2">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                            <h5>Groove Collection</h5>
                            <p>Discover the latest styles</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/banner_03_desktop-Strapless_Bras.webp') }}" class="d-block w-100"
                            alt="Banner 3">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                            <h5>WOW Collection</h5>
                            <p>Elevate your wardrobe</p>
                        </div>
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Explore Our Categories -->
    <section class="py-5 bg-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Explore Our Categories</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-6 col-md-3">
                    <a href="#" class="d-block shadow-sm rounded overflow-hidden">
                        <img src="{{ asset('images/Lifestyle_bac43633-621a-4cea-b59e-7c1b1f88dc07.avif') }}"
                            class="img-fluid rounded" alt="Lifestyle">
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#" class="d-block shadow-sm rounded overflow-hidden">
                        <img src="{{ asset('images/Woman.avif') }}" class="img-fluid rounded" alt="Woman">
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#" class="d-block shadow-sm rounded overflow-hidden">
                        <img src="{{ asset('images/Sports.avif') }}" class="img-fluid rounded" alt="Sports">
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="#" class="d-block shadow-sm rounded overflow-hidden">
                        <img src="{{ asset('images/Fashion.avif') }}" class="img-fluid rounded" alt="Fashion">
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Blog Posts -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="fw-bold text-center mb-4">Latest Blog Posts</h2>
            <div class="row g-4 justify-content-center">

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('images/Push.webp') }}" class="card-img-top" alt="Blog 1">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Lift, Support, or Both? The Bra Debate That Deserves Your...
                            </h5>
                            <p class="text-muted small mb-2">17 Oct, 2025</p>
                            <a href="#" class="text-primary fw-semibold text-decoration-none">Read the story →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('images/ttt.webp') }}" class="card-img-top" alt="Blog 2">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Stop Guessing Your Panty Size: The At-Home Guide Every
                                Woman...</h5>
                            <p class="text-muted small mb-2">16 Oct, 2025</p>
                            <a href="#" class="text-primary fw-semibold text-decoration-none">Read the story →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('images/Boxer-Shorts-v-s-Classic-Underwear.webp') }}" class="card-img-top"
                            alt="Blog 3">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Boxer Shorts v/s Classic Underwear: Choosing the Right
                                Fit...</h5>
                            <p class="text-muted small mb-2">13 Oct, 2025</p>
                            <a href="#" class="text-primary fw-semibold text-decoration-none">Read the story →</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- More Blog Posts -->
    {{-- <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-4 justify-content-center">

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('images/Sleep-Bra_42b94557-9706-41be-9e66-427a54d9ffe1.webp') }}"
                            class="card-img-top" alt="Blog 4">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Lift, Support, or Both? The Bra Debate That Deserves Your...
                            </h5>
                            <p class="text-muted small mb-2">17 Oct, 2025</p>
                            <a href="#" class="text-primary fw-semibold text-decoration-none">Read the story →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('images/The-Best-Travel-Friendly-Outerwear-for-Hot-_-Humid-Destinations_2ba496d5-83d7-4304-a020-10c5a0c15de3.webp') }}"
                            class="card-img-top" alt="Blog 5">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Stop Guessing Your Panty Size: The At-Home Guide Every
                                Woman...</h5>
                            <p class="text-muted small mb-2">16 Oct, 2025</p>
                            <a href="#" class="text-primary fw-semibold text-decoration-none">Read the story →</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('images/T-Shirt-_-Pant-combo_aab09530-9bd2-4f6c-aa4e-135cbd8f6c5b.webp') }}"
                            class="card-img-top" alt="Blog 6">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold">Boxer Shorts v/s Classic Underwear: Choosing the Right
                                Fit...</h5>
                            <p class="text-muted small mb-2">13 Oct, 2025</p>
                            <a href="#" class="text-primary fw-semibold text-decoration-none">Read the story →</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section> --}}

@endsection
