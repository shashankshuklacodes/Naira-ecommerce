@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <script src="{{ asset('admin-panel/js/my/ckeditor/ckeditor.js') }}"></script>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">

                <div class="page-header">
                    <div class="title">
                        <h4>Add New Product</h4>
                    </div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">Add Product</li>
                    </ol>
                </div>

                <div class="pd-20 card-box mb-30">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h4 class="mb-0 text-dark">Product Information</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- ADDED: Category -->
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Category *</label>
                                        <select name="category_id" id="category_id" class="form-control" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Subcategory -->
                                    <div class="col-md-4">
                                        <label>Subcategory *</label>
                                        <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                                            <option value="">Select Subcategory</option>
                                        </select>
                                    </div>

                                    <!-- Innercategory -->
                                    <div class="col-md-4">
                                        <label>Innercategory *</label>
                                        <select name="innercategory_id" id="innercategory_id" class="form-control" required>
                                            <option value="">Select Innercategory</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Product Name *</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name') }}" required>
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label>Product Code (SKU) *</label>
                                        <input type="text" name="sku" class="form-control"
                                            value="{{ old('sku') }}" required>
                                        @error('sku')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Price (₹) *</label>
                                        <input type="number" name="price" class="form-control"
                                            value="{{ old('price') }}" required>
                                        @error('price')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label>Stock *</label>
                                        <input type="number" name="stock" class="form-control"
                                            value="{{ old('stock') }}" required>
                                        @error('stock')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label>Material</label>
                                        <input type="text" name="material" class="form-control"
                                            value="{{ old('material') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Short Description</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label>Long Description</label>
                                    <textarea name="long_description" class="ckeditor" rows="3">{{ old('long_description') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Features (comma separated)</label>
                                    <input type="text" name="features" class="form-control"
                                        value="{{ old('features') }}">
                                </div>

                                <!-- Colors -->
                                <div class="mb-3">
                                    <label>Colors</label>
                                    <div id="colorFields">
                                        <div class="row mb-2">
                                            <div class="col-md-5">
                                                <input type="text" name="colors[name][]" class="form-control"
                                                    placeholder="Color Name">
                                            </div>
                                            <div class="col-md-5">
                                                <input type="color" name="colors[code][]"
                                                    class="form-control form-control-color" value="#000000">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger removeColor">X</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" id="addColor" class="btn btn-sm btn-primary mt-2">+ Add
                                        Color</button>
                                </div>

                                <div class="mb-3">
                                    <label>Sizes</label>
                                    <div class="row">
                                        @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                            <div class="col-md-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="sizes[]"
                                                        value="{{ $size }}"
                                                        {{ in_array($size, old('sizes', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label">{{ $size }}</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Thumbnail</label>
                                    <input type="file" name="thumbnail" class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label>Images</label>
                                    <input type="file" name="images[]" class="form-control" multiple>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Gender</label>
                                        <select name="gender" class="form-control">
                                            <option value="">Select</option>
                                            <option value="Men" {{ old('gender') == 'Men' ? 'selected' : '' }}>Men
                                            </option>
                                            <option value="Women" {{ old('gender') == 'Women' ? 'selected' : '' }}>Women
                                            </option>
                                            <option value="Unisex" {{ old('gender') == 'Unisex' ? 'selected' : '' }}>
                                                Unisex</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                                Active</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <a href="{{ route('admin.products.index') }}"
                                        class="btn btn-secondary me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- ADDED AJAX SCRIPT -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#category_id').change(function() {
                let categoryId = $(this).val();
                let subSelect = $('#subcategory_id');
                let innerSelect = $('#innercategory_id');

                // Reset
                subSelect.html('<option value="">-- Loading... --</option>');
                innerSelect.html('<option value="">-- Select Subcategory First --</option>');

                if (!categoryId) {
                    subSelect.html('<option value="">-- Select Category First --</option>');
                    return;
                }

                // DYNAMIC URL: /admin/get-subcategories/5
                $.get('/admin/get-subcategories/' + categoryId, function(data) {
                    subSelect.html('<option value="">-- Select Subcategory --</option>');
                    if (data.length > 0) {
                        $.each(data, function(k, v) {
                            subSelect.append('<option value="' + v.id + '">' + v.name +
                                '</option>');
                        });
                    } else {
                        subSelect.html('<option value="">-- No Subcategories --</option>');
                    }
                }).fail(function() {
                    subSelect.html('<option value="">-- Error Loading --</option>');
                });
            });

            $('#subcategory_id').change(function() {
                let subId = $(this).val();
                let innerSelect = $('#innercategory_id');

                innerSelect.html('<option value="">-- Loading... --</option>');

                if (!subId) {
                    innerSelect.html('<option value="">-- Select Subcategory First --</option>');
                    return;
                }

                $.get('/admin/get-innercategories/' + subId, function(data) {
                    innerSelect.html('<option value="">-- Select Innercategory --</option>');
                    if (data.length > 0) {
                        $.each(data, function(k, v) {
                            innerSelect.append('<option value="' + v.id + '">' + v.name +
                                '</option>');
                        });
                    } else {
                        innerSelect.html('<option value="">-- No Innercategories --</option>');
                    }
                });
            });
        });
    </script>

    <script>
        document.getElementById('addColor').addEventListener('click', function() {
            let field = `
            <div class="row mb-2">
                <div class="col-md-5">
                    <input type="text" name="colors[name][]" class="form-control" placeholder="Color Name">
                </div>
                <div class="col-md-5">
                    <input type="color" name="colors[code][]" class="form-control form-control-color" value="#000000">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger removeColor">X</button>
                </div>
            </div>`;
            document.getElementById('colorFields').insertAdjacentHTML('beforeend', field);
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('removeColor')) {
                e.target.closest('.row').remove();
            }
        });
    </script>
@endsection
