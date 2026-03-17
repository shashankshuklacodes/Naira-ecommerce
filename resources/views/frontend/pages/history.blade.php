@extends('layouts.masterLayout')

@section('title', 'History - E-Com')

@section('content')

<!-- Fullscreen Banner Section -->
<section class="position-relative text-center text-white banner-section"
    style="height: 100vh;
           background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                       url('{{ asset('images/history-banner.jpg') }}') center/cover no-repeat;">
    <div class="d-flex flex-column justify-content-center align-items-center h-100 px-3">
        <h1 class="display-3 fw-bold mb-4" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.8);">
            E-Com: Our Story
        </h1>
        <p class="lead fw-semibold mb-4"
           style="max-width: 700px; font-size: clamp(1rem, 1.3vw, 1.3rem); text-shadow: 1px 1px 5px rgba(0,0,0,0.7);">
           From a bold beginning in 2015 to a global innovator, explore how E-Com shapes the future of technology and design.
        </p>
        <a href="#milestones" class="btn btn-primary btn-lg px-5 py-3 rounded-4"
           style="font-weight: 700; background-color: #0056b3; border: 2px solid #003d80; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);">
           Explore Our Journey
        </a>
    </div>
</section>

<!-- Milestones Section -->
<section id="milestones" class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark mb-3" style="font-size: clamp(1.8rem, 2.5vw, 2.25rem);">Milestones of E-Com</h2>
        <div class="mx-auto mb-3" style="width: 100px; height: 4px; background-color: #007bff; border-radius: 2px;"></div>
        <p class="text-muted" style="font-size: clamp(0.9rem, 1.3vw, 1rem);">A journey of growth, innovation, and global impact.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-10">
            <div class="timeline position-relative">
                <!-- Vertical line -->
                <div class="position-absolute top-0 bottom-0 start-50 translate-middle-x"
                     style="width: 2px; height: 90%; background-color: #007bff; z-index: 0;"></div>

                <!-- Milestone Item Template -->
                @php
                    $milestones = [
                        ['year'=>'2015','title'=>'Founded in 2015','desc'=>'Started in Mumbai with a vision to merge technology and design, laying the groundwork for innovation.','color'=>'primary','icon'=>'gear'],
                        ['year'=>'2018','title'=>'Growth in 2018','desc'=>'Expanded to Delhi and Bangalore, launching smart apparel and earning a design award.','color'=>'success','icon'=>'bar-chart'],
                        ['year'=>'2021','title'=>'Global Expansion (2021)','desc'=>'Entered the USA, UK, and Japan, partnering with Adidas for eco-friendly products.','color'=>'info','icon'=>'globe'],
                        ['year'=>'2023','title'=>'Sustainability (2023)','desc'=>"Launched 'Green Innovation' with recycled materials, earning a sustainability certification.",'color'=>'warning','icon'=>'lightbulb'],
                        ['year'=>'2025','title'=>'Future Vision (2025)','desc'=>'As of October 08, 2025, launching an AI design platform to expand into 20 new countries.','color'=>'primary','icon'=>'rocket'],
                    ];
                @endphp

                @foreach($milestones as $milestone)
                <div class="timeline-item mb-4 position-relative">
                    <div class="timeline-dot bg-{{ $milestone['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-{{ $milestone['icon'] }}"></i>
                    </div>
                    <div class="timeline-content ms-5 ps-4 border-start border-3 border-{{ $milestone['color'] }} bg-light p-4 rounded-3 shadow-sm">
                        <h5 class="fw-bold mb-2 text-dark">{{ $milestone['title'] }}</h5>
                        <p class="text-muted mb-0">{{ $milestone['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="py-5 bg-light position-relative">
    <div class="container text-center">
        <h3 class="fw-bold mb-4" style="color: #333; font-size: clamp(1.5rem, 2vw, 2rem);">Our Mission</h3>
        <div class="mx-auto mb-4" style="width: 80px; height: 3px; background-color: #007bff; border-radius: 1px;"></div>
        <p class="text-muted mx-auto" style="max-width: 800px; font-size: clamp(0.9rem, 1.2vw, 1.1rem); line-height: 1.6;">
            At E-Com, we blend creativity and technology to inspire and empower. Guided by innovation, sustainability,
            and excellence, we aim to lead globally while making a positive impact on communities.
        </p>
    </div>
</section>

<style>
/* Timeline Dot Styling */
.timeline-dot {
    width: 40px;
    height: 40px;
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
    font-size: clamp(0.9rem, 1.5vw, 1.25rem); /* icon responsive */
    transition: all 0.3s ease;
}

/* Timeline Content */
.timeline-content {
    margin-left: 60px;
    padding-left: 1rem;
    transition: all 0.3s ease;
}

/* Hover Effects */
.hover-shadow:hover {
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}

/* Responsive Adjustments */
@media (max-width: 576px) {
    .timeline-dot { width: 30px; height: 30px; font-size: 0.9rem; }
    .timeline-content { margin-left: 50px; padding-left: 0.5rem; }
}

@media (min-width: 577px) and (max-width: 768px) {
    .timeline-dot { width: 35px; height: 35px; font-size: 1rem; }
    .timeline-content { margin-left: 55px; padding-left: 0.75rem; }
}

@media (min-width: 769px) and (max-width: 992px) {
    .timeline-dot { width: 40px; height: 40px; font-size: 1.1rem; }
    .timeline-content { margin-left: 60px; padding-left: 1rem; }
}

@media (min-width: 993px) {
    .timeline-dot { width: 45px; height: 45px; font-size: 1.25rem; }
    .timeline-content { margin-left: 70px; padding-left: 1rem; }
}
</style>

@endsection
