@extends('layouts.masterLayout')

@section('title', 'Export - Zen-X')

@section('content')
    <!-- Banner Section -->
    <section class="position-relative text-center overflow-hidden bg-dark export-banner"
        style="min-height: 90vh; padding: 60px 15px; background: linear-gradient(135deg, #1e272e, #485460);">
        <img src="{{ asset('images/export-banner.jpg') }}" alt="Zen-X Export Banner"
            class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';" style="z-index: 0;">
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-fallback"
            style="background: linear-gradient(135deg, #1e272e, #485460); display: none; z-index: 0;"></div>
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-overlay"
            style="background: rgba(0, 0, 0, 0.4); z-index: 1;"></div>
        <div class="d-flex flex-column justify-content-center align-items-center h-100 position-relative z-2">
            <h1 class="display-4 fw-bold text-white mb-3" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.8);">Export at Zen-X</h1>
            <p class="lead text-white fw-semibold" style="max-width: 600px; font-size: clamp(1rem, 2.5vw, 1.2rem); text-shadow: 1px 1px 5px rgba(0,0,0,0.7);">
                Explore our extensive export operations, global market presence, and commitment to quality as of 03:37 PM IST on Wednesday, October 08, 2025.
            </p>
        </div>
    </section>

    <!-- Content Section -->
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark" style="font-size: clamp(1.8rem, 3vw, 2.5rem);">Export Details</h2>
            <div class="mx-auto mb-4" style="width: 80px; height: 3px; background-color: #007bff; border-radius: 2px;"></div>
            <p class="text-muted" style="max-width: 700px; margin: 0 auto; font-size: clamp(1rem, 1.5vw, 1.1rem);">
                Welcome to the Export page of Zen-X. This section provides an in-depth look at our international export strategies, product distribution across 20+ countries, and partnerships that drive our global success. Updated as of 03:37 PM IST on Wednesday, October 08, 2025.
            </p>
        </div>

        <!-- Export Overview Cards -->
        <div class="row mt-5 justify-content-center">
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-3" style="font-size: clamp(1.2rem, 2vw, 1.5rem);">Global Reach</h5>
                            <p class="text-muted" style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Zen-X exports to over 20 countries, including the USA, UK, Japan, and India, supported by a robust logistics network ensuring timely deliveries.</p>
                        </div>
                        <a href="#global-reach" class="btn btn-outline-primary mt-3" style="font-size: clamp(0.8rem, 1.5vw, 1rem);">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-3" style="font-size: clamp(1.2rem, 2vw, 1.5rem);">Quality Standards</h5>
                            <p class="text-muted" style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Our products adhere to ISO 9001 and CE certifications, ensuring top-tier quality for global markets with rigorous testing protocols.</p>
                        </div>
                        <a href="#quality-standards" class="btn btn-outline-primary mt-3" style="font-size: clamp(0.8rem, 1.5vw, 1rem);">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-3" style="font-size: clamp(1.2rem, 2vw, 1.5rem);">Partnerships</h5>
                            <p class="text-muted" style="font-size: clamp(0.9rem, 1.5vw, 1rem);">We partner with industry leaders like Adidas and local distributors to streamline export processes and enhance global reach.</p>
                        </div>
                        <a href="#partnerships" class="btn btn-outline-primary mt-3" style="font-size: clamp(0.8rem, 1.5vw, 1rem);">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-3" style="font-size: clamp(1.2rem, 2vw, 1.5rem);">Sustainability Efforts</h5>
                            <p class="text-muted" style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Our export strategy includes eco-friendly packaging and carbon-neutral shipping options to reduce environmental impact.</p>
                        </div>
                        <a href="#sustainability" class="btn btn-outline-primary mt-3" style="font-size: clamp(0.8rem, 1.5vw, 1rem);">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Statistics Accordion -->
        <div class="mt-5">
            <h3 class="fw-bold text-center mb-4" style="font-size: clamp(1.6rem, 2.5vw, 2rem);">Export Statistics</h3>
            <div class="accordion" id="exportAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingStats">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseStats" aria-expanded="false" aria-controls="collapseStats"
                            style="font-size: clamp(1rem, 1.8vw, 1.3rem);">
                            View Export Statistics
                        </button>
                    </h2>
                    <div id="collapseStats" class="accordion-collapse collapse" aria-labelledby="headingStats"
                        data-bs-parent="#exportAccordion">
                        <div class="accordion-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover shadow-sm">
                                    <thead class="table-primary">
                                        <tr>
                                            <th style="font-size: clamp(0.9rem, 1.5vw, 1.1rem);">Region</th>
                                            <th style="font-size: clamp(0.9rem, 1.5vw, 1.1rem);">Countries</th>
                                            <th style="font-size: clamp(0.9rem, 1.5vw, 1.1rem);">Annual Export (in USD)</th>
                                            <th style="font-size: clamp(0.9rem, 1.5vw, 1.1rem);">Year</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">North America</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">USA, Canada</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">5.2 Million</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">2024</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Europe</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">UK, Germany, France</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">3.8 Million</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">2024</td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Asia</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Japan, India, Singapore</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">2.5 Million</td>
                                            <td style="font-size: clamp(0.9rem, 1.5vw, 1rem);">2024</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-muted text-center mt-3" style="font-size: clamp(0.9rem, 1.5vw, 1rem);">Data reflects Zen-X's export performance as of October 08, 2025, subject to annual audits.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Details Accordion -->
        <div class="mt-5">
            <h3 class="fw-bold text-center mb-4" style="font-size: clamp(1.6rem, 2.5vw, 2rem);">Key Export Highlights</h3>
            <div class="accordion" id="highlightsAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingHighlights">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseHighlights" aria-expanded="false" aria-controls="collapseHighlights"
                            style="font-size: clamp(1rem, 1.8vw, 1.3rem);">
                            View Key Highlights
                        </button>
                    </h2>
                    <div id="collapseHighlights" class="accordion-collapse collapse" aria-labelledby="headingHighlights"
                        data-bs-parent="#highlightsAccordion">
                        <div class="accordion-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item" style="font-size: clamp(0.9rem, 1.5vw, 1rem);"><strong>Logistics Network:</strong> Over 15 shipping hubs across continents for efficient delivery.</li>
                                <li class="list-group-item" style="font-size: clamp(0.9rem, 1.5vw, 1rem);"><strong>Product Range:</strong> Includes smart apparel, eco-friendly materials, and tech accessories.</li>
                                <li class="list-group-item" style="font-size: clamp(0.9rem, 1.5vw, 1rem);"><strong>Market Growth:</strong> 20% year-on-year growth in export revenue since 2021.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom Animations */
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @keyframes fadeInUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Hover Effects */
        .hover-shadow:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        /* Transition for all elements */
        .transition-all {
            transition: all 0.3s ease;
        }

        /* Responsive Adjustments */
        @media (max-width: 576px) {
            .export-banner { min-height: 50vh; padding: 20px 10px; }
            .display-4 { font-size: 1.5rem; }
            .lead { font-size: 0.9rem; max-width: 90%; }
            .py-5 { padding: 20px 0; }
            h2, h3 { font-size: 1.5rem; }
            .text-muted { font-size: 0.9rem; }
            .card { margin-bottom: 1rem; }
            .btn { padding: 0.4rem 0.8rem; font-size: 0.8rem; }
            .table-responsive { font-size: 0.8rem; }
            .list-group-item { font-size: 0.85rem; }
            .accordion-button { font-size: 0.9rem; padding: 0.4rem; }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .export-banner { min-height: 70vh; padding: 30px 15px; }
            .display-4 { font-size: 2rem; }
            .lead { font-size: 1rem; }
            .py-5 { padding: 30px 0; }
            h2, h3 { font-size: 1.8rem; }
            .btn { padding: 0.6rem 1.2rem; font-size: 0.9rem; }
            .table-responsive { font-size: 0.9rem; }
            .accordion-button { font-size: 1rem; }
        }

        @media (min-width: 769px) {
            .export-banner { min-height: 100vh; }
            .display-4 { font-size: 3rem; }
            .lead { font-size: 1.2rem; }
            .py-5 { padding: 50px 0; }
            h2, h3 { font-size: 2.5rem; }
            /* .btn { padding: 0.8rem 2rem; font-size: 1.1rem; } */
            .table-responsive { font-size: 1rem; }
            .accordion-button { font-size: 1.2rem; }
        }
    </style>
@endsection
