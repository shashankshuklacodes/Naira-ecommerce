<header>
    <nav class="navbar navbar-expand-lg py-3 px-4 shadow-sm fixed-top" style="background:#fff;">
        <div class="container-fluid">

            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="{{ route('home') }}"
                style="font-size:2rem; color:#111; letter-spacing:2px; text-decoration:none;">
                <img width="100px" src="{{ asset('images/zen-x.png') }}" alt="">
                {{-- ZEN-<span class="text-primary">X</span> --}}
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-primary fs-4"></i>
            </button>

            <!-- MAIN NAVIGATION -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav mx-auto d-flex align-items-center" style="gap: 1.4rem;">
                    @foreach ($header_categories as $index => $category)
                        @php
                            $translate = match ($index) {
                                0 => '-18%',
                                1 => '-28%',
                                2 => '-38%',
                                default => '-25%',
                            };
                        @endphp

                        <div class="nav-item dropdown position-relative">

                            <!-- MEN / WOMEN / KIDS – UNDERLINE PURA HATA DIYA -->
                            <a class="text-uppercase fw-bold category-link" href="javascript:void(0)" style="font-size:1rem;
                                                          letter-spacing:2.3px;
                                                          color:#111;
                                                          padding:8px 14px;
                                                          border-radius:8px;
                                                          transition:all 0.3s ease;
                                                          text-decoration:none !important;
                                                          box-shadow:none !important;
                                                          border-bottom:none !important;">
                                {{ $category->name }}
                            </a>

                            <!-- MEGA MENU -->
                            <div class="mega-menu shadow-lg border-0 rounded-4" style="display:none;
                                                            position:absolute;
                                                            top:100%;
                                                            left:50%;
                                                            transform:translateX({{ $translate }})!important;
                                                            width:1200px;
                                                            max-width:92vw;
                                                            background:#fff;
                                                            z-index:1050;
                                                            margin-top:4px !important;
                                                            padding:24px;">
                                <div class="row g-4">
                                    @foreach ($category->subcategories as $subcategory)
                                        <div class="col-lg-3 col-md-4 col-6">
                                            <h6 class="fw-bold text-uppercase mb-3" style="font-size:0.95rem; color:#000;">
                                                {{ $subcategory->name }}
                                            </h6>
                                            <ul class="list-unstyled">
                                                @foreach ($subcategory->innercategories as $innercat)
                                                    <li class="mb-2">
                                                        <a href="{{ route('product.byInnercategory', $innercat->id) }}"
                                                            class="text-decoration-none text-muted hover-link d-block py-1
                                                                                                                              {{ request()->routeIs('product.byInnercategory') && request()->route('id') == $innercat->id ? 'text-primary fw-bold' : '' }}">
                                                            {{ strtoupper($innercat->name) }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Invisible Bridge (Hover Gap Fix) -->
                            <div class="hover-bridge"></div>
                        </div>
                    @endforeach

                    <!-- BLOG | HISTORY | EXPORT -->
                    <div class="d-flex align-items-center gap-3 ms-auto">
                        <a href="{{ route('blogs') }}" class="text-uppercase fw-bold text-secondary hover-primary"
                            style="font-size:0.9rem; text-decoration:none !important;">BLOG</a>
                        <a href="{{ route('history') }}" class="text-uppercase fw-bold text-secondary hover-primary"
                            style="font-size:0.9rem; text-decoration:none !important;">HISTORY</a>
                        <a href="{{ route('export') }}" class="text-uppercase fw-bold text-secondary hover-primary"
                            style="font-size:0.9rem; text-decoration:none !important;">EXPORT</a>
                    </div>
                </div>
            </div>

            <!-- Right Icons -->
            <div class="d-flex align-items-center gap-4">
                <form>
                    <input class="form-control rounded-pill py-2" type="search" placeholder="Discover Zen-X styles..."
                        style="width:280px; font-size:0.9rem;">
                </form>
                <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}" class="text-dark"><i
                        class="fas fa-heart fs-5"></i></a>
                <a href="{{ auth()->check() ? route('cart.index') : route('login') }}"
                    class="text-dark position-relative">
                    <i class="fas fa-shopping-bag fs-5"></i>
                    <span class="badge bg-danger rounded-pill position-absolute"
                        style="font-size:0.65rem; top:-8px; right:-8px;">
                        {{ $cartCount ?? 0 }}
                    </span>
                </a>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown"><i class="fas fa-user fs-5 text-dark"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        @auth
                            <li><a class="dropdown-item" href="{{ route('profile') }}">My Profile</a></li>
                            <li><a class="dropdown-item" href="#">My Orders</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">@csrf <button
                                        class="dropdown-item text-danger">Logout</button></form>
                            </li>
                        @else
                            <li><a class="dropdown-item" href="{{ route('login') }}">Login</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}">Register</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- FINAL CSS – UNDERLINE PURA GAYAB -->
<style>
    /* MEN/WOMEN/KIDS – Underline kabhi nahi aayega */
    .category-link,
    .category-link:hover,
    .category-link:focus,
    .category-link:active {
        text-decoration: none !important;
        box-shadow: none !important;
        border-bottom: none !important;
        outline: none !important;
    }

    body {
        padding-top: 90px;
    }

    .category-link:hover {
        color: #0d6efd !important;
        background: rgba(13, 110, 253, 0.08) !important;
    }

    .hover-link:hover {
        color: #0d6efd !important;
        padding-left: 12px;
        background: #f8f9ff;
        border-radius: 6px;
        transition: all 0.2s;
    }

    /* Invisible hover bridge */
    .hover-bridge {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        height: 20px;
        background: transparent;
        z-index: 1049;
    }

    /* Desktop Hover */
    @media (min-width: 992px) {
        .nav-item.dropdown:hover>.mega-menu {
            display: block !important;
        }
    }

    /* Mobile Click */
    @media (max-width: 991px) {
        .mega-menu {
            position: static !important;
            transform: none !important;
            width: 100%;
            border-radius: 12px;
            margin: 12px 0;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.18);
        }

        .mega-menu.show {
            display: block !important;
        }
    }
</style>

<!-- FINAL JS -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const links = document.querySelectorAll('.category-link');

        links.forEach(link => {
            link.addEventListener('click', function (e) {
                if (window.innerWidth <= 991) {
                    e.preventDefault();
                    e.stopPropagation();

                    const menu = this.closest('.nav-item.dropdown').querySelector('.mega-menu');
                    document.querySelectorAll('.mega-menu.show').forEach(m => m.classList
                        .remove('show'));
                    menu.classList.add('show');
                }
            });
        });

        document.addEventListener('click', function (e) {
            if (window.innerWidth <= 991 && !e.target.closest('.navbar')) {
                document.querySelectorAll('.mega-menu.show').forEach(m => m.classList.remove('show'));
            }
        });

        document.querySelectorAll('.mega-menu').forEach(menu => {
            menu.addEventListener('click', e => e.stopPropagation());
        });
    });
</script>