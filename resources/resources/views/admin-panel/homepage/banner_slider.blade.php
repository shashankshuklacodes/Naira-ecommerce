@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="xs-pd-20-10 pd-ltr-20">
            <div class="title pb-20 text-center">
                <h2 class="h3 mb-0">Banner Slider Settings</h2>
                <p class="mt-2 text-muted">Manage your homepage banner carousel</p>
            </div>

            @if (session('success'))
                <div id="success-alert" class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <script>
                    setTimeout(() => {
                        let a = document.getElementById('success-alert');
                        if (a) a.remove();
                    }, 4000);
                </script>
            @endif

            <div class="card-box p-4">
                <form action="{{ route('admin.banner_slider.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div id="slides-container">
                        @php
                            // First time default empty slide, otherwise use stored slides
                            $slides = old(
                                'slides',
                                $banner->slides ?? [['image' => null, 'title' => '', 'desc' => '']],
                            );
                        @endphp

                        @foreach ($slides as $index => $slide)
                            <div class="slide-item border rounded p-3 mb-3 position-relative bg-light">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0 text-primary">Slide {{ $index + 1 }}</h5>
                                    <button type="button" class="btn btn-sm btn-danger remove-slide">Remove</button>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Banner Image</label>
                                        <input type="file" name="slides[{{ $index }}][image]"
                                            class="form-control form-control-sm" accept="image/*">

                                        @if (!empty($slide['image']))
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $slide['image']) }}" class="img-thumbnail"
                                                    style="max-height: 100px;">
                                                <small class="text-muted d-block">Current Image</small>
                                            </div>
                                            <input type="hidden" name="slides[{{ $index }}][existing_image]"
                                                value="{{ $slide['image'] }}">
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Title</label>
                                        <input type="text" name="slides[{{ $index }}][title]" class="form-control"
                                            value="{{ old("slides.$index.title", $slide['title'] ?? '') }}" required>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-bold">Description</label>
                                        <textarea name="slides[{{ $index }}][desc]" class="form-control" rows="2" required>{{ old("slides.$index.desc", $slide['desc'] ?? '') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-center mb-4">
                        <button type="button" id="add-slide" class="btn btn-outline-primary">
                            Add New Slide
                        </button>
                    </div>

                    <hr>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success px-5">
                            Save All Slides
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let slideIndex = {{ count($slides) }};

        document.getElementById('add-slide').addEventListener('click', function() {
            const container = document.getElementById('slides-container');
            const template = `
            <div class="slide-item border rounded p-3 mb-3 position-relative bg-light">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 text-primary">Slide ${slideIndex + 1}</h5>
                    <button type="button" class="btn btn-sm btn-danger remove-slide">Remove</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Banner Image</label>
                        <input type="file" name="slides[${slideIndex}][image]" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="slides[${slideIndex}][title]" class="form-control" placeholder="Slide Title" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="slides[${slideIndex}][desc]" class="form-control" rows="2" placeholder="Short description" required></textarea>
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', template);
            slideIndex++;
        });

        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-slide')) {
                e.target.closest('.slide-item').remove();
            }
        });
    </script>
@endsection
