<!-- resources/views/admin-panel/homepage/women_section.blade.php -->
@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="xs-pd-20-10 pd-ltr-20">
            <div class="title pb-20 text-center">
                <h2 class="h3 mb-0">Women Section Settings</h2>
                <p class="mt-2 text-muted">Customize banner and section title</p>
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
                <form action="{{ route('admin.women_section.save') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Banner Settings -->
                    <div class="border rounded p-4 mb-4 bg-light">
                        <h5 class="text-primary mb-3">Banner Settings</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Banner Image</label>
                                <input type="file" name="banner_image" class="form-control form-control-sm"
                                    accept="image/*">
                                @if ($section->banner_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $section->banner_image) }}" class="img-thumbnail"
                                            style="max-height: 120px;">
                                        <small class="text-muted d-block">Current Banner</small>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Banner Title</label>
                                <input type="text" name="banner_title" class="form-control"
                                    value="{{ old('banner_title', $section->banner_title) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Banner Subtitle</label>
                                <input type="text" name="banner_subtitle" class="form-control"
                                    value="{{ old('banner_subtitle', $section->banner_subtitle) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Button Text</label>
                                <input type="text" name="banner_button_text" class="form-control"
                                    value="{{ old('banner_button_text', $section->banner_button_text) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Button URL</label>
                                <input type="text" name="banner_button_url" class="form-control"
                                    value="{{ old('banner_button_url', $section->banner_button_url) }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Section Title & Tab -->
                    <div class="border rounded p-4 bg-light">
                        <h5 class="text-primary mb-3">Section Settings</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Section Title</label>
                                <input type="text" name="section_title" class="form-control"
                                    value="{{ old('section_title', $section->section_title) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Active Tab</label>
                                <select name="active_tab" class="form-select" required>
                                    <option value="Men"
                                        {{ old('active_tab', $section->active_tab) == 'Men' ? 'selected' : '' }}>Men
                                    </option>
                                    <option value="Women"
                                        {{ old('active_tab', $section->active_tab) == 'Women' ? 'selected' : '' }}>Women
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success px-5">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
