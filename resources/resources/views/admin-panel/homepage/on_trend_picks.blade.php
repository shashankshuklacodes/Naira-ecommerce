@extends('adminLayouts.a-masterLayout')

@section('adminContent')
<div class="main-container">
    <div class="xs-pd-20-10 pd-ltr-20">
        <div class="title pb-20 text-center">
            <h2 class="h3 mb-0">On-Trend Picks Settings</h2>
            <p class="mt-2 text-muted">Add or update your trending section</p>
        </div>

        @if (session('success'))
            <div id="success-alert" class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <script>
                setTimeout(() => document.getElementById('success-alert')?.remove(), 4000);
            </script>
        @endif

        <div class="card-box p-4">
            <form action="{{ route('admin.on_trend_picks.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Heading and Subheading -->
                <div class="row g-3 mb-4 p-3 border rounded bg-light">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-primary">Main Heading</label>
                        <input type="text" name="heading" class="form-control"
                               value="{{ old('heading', $section->heading ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-primary">Subheading</label>
                        <input type="text" name="subheading" class="form-control"
                               value="{{ old('subheading', $section->subheading ?? '') }}" required>
                    </div>
                </div>

                <!-- Cards Section -->
                <div id="cards-container">
                    @php
                        $cards = old('cards', $section->cards ?? [
                            ['image' => null, 'title' => '', 'subtitle' => '', 'button_text' => '', 'button_url' => '']
                        ]);
                    @endphp

                    @foreach ($cards as $index => $card)
                        <div class="card-item border rounded p-4 mb-3 position-relative bg-white shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0 text-primary">Card {{ $index + 1 }}</h5>
                                <button type="button" class="btn btn-sm btn-danger remove-card">Remove</button>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Image</label>
                                    <input type="file" name="cards[{{ $index }}][image]" class="form-control form-control-sm" accept="image/*">
                                    @if (!empty($card['image']))
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $card['image']) }}" class="img-thumbnail" style="max-height: 100px;">
                                            <small class="text-muted d-block">Current Image</small>
                                        </div>
                                        <input type="hidden" name="cards[{{ $index }}][existing_image]" value="{{ $card['image'] }}">
                                    @endif
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Title</label>
                                    <input type="text" name="cards[{{ $index }}][title]" class="form-control"
                                           value="{{ old("cards.$index.title", $card['title'] ?? '') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Subtitle</label>
                                    <input type="text" name="cards[{{ $index }}][subtitle]" class="form-control"
                                           value="{{ old("cards.$index.subtitle", $card['subtitle'] ?? '') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Button Text</label>
                                    <input type="text" name="cards[{{ $index }}][button_text]" class="form-control"
                                           value="{{ old("cards.$index.button_text", $card['button_text'] ?? '') }}" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">Button URL</label>
                                    <input type="text" name="cards[{{ $index }}][button_url]" class="form-control"
                                           value="{{ old("cards.$index.button_url", $card['button_url'] ?? '') }}"
                                           placeholder="# or https://example.com" required>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mb-4">
                    <button type="button" id="add-card" class="btn btn-outline-primary">
                        + Add New Card
                    </button>
                </div>

                <hr>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-5">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let cardIndex = {{ count($cards) }};

    document.getElementById('add-card').addEventListener('click', () => {
        const container = document.getElementById('cards-container');
        const template = `
            <div class="card-item border rounded p-4 mb-3 position-relative bg-white shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0 text-primary">Card ${cardIndex + 1}</h5>
                    <button type="button" class="btn btn-sm btn-danger remove-card">Remove</button>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Image</label>
                        <input type="file" name="cards[${cardIndex}][image]" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="cards[${cardIndex}][title]" class="form-control" placeholder="Title" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Subtitle</label>
                        <input type="text" name="cards[${cardIndex}][subtitle]" class="form-control" placeholder="Subtitle" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="cards[${cardIndex}][button_text]" class="form-control" placeholder="EXPLORE NOW" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">Button URL</label>
                        <input type="text" name="cards[${cardIndex}][button_url]" class="form-control" placeholder="# or https://example.com" required>
                    </div>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', template);
        cardIndex++;
    });

    document.addEventListener('click', e => {
        if (e.target && e.target.classList.contains('remove-card')) {
            e.target.closest('.card-item').remove();
        }
    });
</script>
@endsection
