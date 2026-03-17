@extends('adminLayouts.a-masterLayout')

@section('styles')
    <style>
        .color-preview {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            vertical-align: middle;
            border: 1px solid #ddd;
        }
    </style>
@endsection

@section('adminContent')
    <script src="{{ asset('admin-panel/js/my/ckeditor/ckeditor.js') }}"></script>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">

                <div class="page-header">
                    <div class="title">
                        <h4>Edit Product</h4>
                    </div>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
                        <li class="breadcrumb-item active">Edit Product</li>
                    </ol>
                </div>

                <div class="pd-20 card-box mb-30">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light">
                            <h4 class="mb-0 text-dark">Edit Product Details</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <!-- ADDED: Category -->
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Category *</label>
                                        <select name="category_id" id="category_id" class="form-control" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Subcategory -->
                                    <div class="col-md-4">
                                        <label>Subcategory *</label>
                                        <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                                            <option value="">Select Subcategory</option>
                                            @if ($product->subcategory)
                                                <option value="{{ $product->subcategory->id }}" selected>
                                                    {{ $product->subcategory->name }}</option>
                                            @endif
                                        </select>
                                    </div>

                                    <!-- Innercategory -->
                                    <div class="col-md-4">
                                        <label>Innercategory *</label>
                                        <select name="innercategory_id" id="innercategory_id" class="form-control" required>
                                            <option value="">Select Innercategory</option>
                                            @if ($product->innercategory)
                                                <option value="{{ $product->innercategory->id }}" selected>
                                                    {{ $product->innercategory->name }}</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Product Name *</label>
                                        <input type="text" name="name" class="form-control" required
                                            value="{{ old('name', $product->name) }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label>Product Code (SKU) *</label>
                                        <input type="text" name="sku" class="form-control" required
                                            value="{{ old('sku', $product->sku) }}">
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label>Price (₹) *</label>
                                        <input type="number" name="price" class="form-control" required step="0.01"
                                            value="{{ old('price', $product->price) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Stock *</label>
                                        <input type="number" name="stock" class="form-control" min="0" required
                                            value="{{ old('stock', $product->stock) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label>Material</label>
                                        <input type="text" name="material" class="form-control"
                                            value="{{ old('material', $product->material) }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label>Long Description</label>
                                    <textarea name="long_description" class="ckeditor" rows="3">{{ old('long_description', $product->long_description) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label>Features (comma separated)</label>
                                    <input type="text" name="features" class="form-control"
                                        value="{{ old('features', implode(',', json_decode($product->features ?? '[]'))) }}">
                                </div>

                                <!-- Colors -->
                                <div class="mb-3">
                                    <label>Colors</label>
                                    <div id="colorFields">
                                        @php $colors = json_decode($product->colors ?? '[]', true); @endphp
                                        @foreach ($colors as $color)
                                            <div class="row mb-2">
                                                <div class="col-md-5">
                                                    <input type="text" name="colors[name][]" class="form-control"
                                                        placeholder="Color Name" value="{{ $color['name'] }}">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="color" name="colors[code][]"
                                                        class="form-control form-control-color"
                                                        value="{{ $color['code'] }}">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger removeColor">X</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" id="addColor" class="btn btn-sm btn-primary mt-2">+ Add
                                        Color</button>
                                </div>

                                <div class="mb-3">
                                    <label>Sizes</label>
                                    <div class="row">
                                        @php $sizes = json_decode($product->sizes ?? '[]', true); @endphp
                                        @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                            <div class="col-md-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="sizes[]"
                                                        value="{{ $size }}"
                                                        {{ in_array($size, $sizes) ? 'checked' : '' }}>
                                                    <label class="form-check-label">{{ $size }}</label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Thumbnail</label><br>
                                    @if ($product->thumbnail)
                                        <img src="{{ asset('storage/' . $product->thumbnail) }}" width="80"
                                            class="mb-2 rounded">
                                    @endif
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
                                            <option value="Men" {{ $product->gender == 'Men' ? 'selected' : '' }}>Men
                                            </option>
                                            <option value="Women" {{ $product->gender == 'Women' ? 'selected' : '' }}>
                                                Women</option>
                                            <option value="Unisex" {{ $product->gender == 'Unisex' ? 'selected' : '' }}>
                                                Unisex</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>
                                                Active</option>
                                            <option value="inactive"
                                                {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <a href="{{ route('admin.products.index') }}"
                                        class="btn btn-secondary me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // === COMMON FUNCTION TO LOAD SUBCATEGORIES ===
    function loadSubcategories(categoryId, selectedSubId = null) {
        let subSelect = $('#subcategory_id');
        subSelect.html('<option value="">-- Loading... --</option>');

        if (!categoryId) {
            subSelect.html('<option value="">-- Select Category First --</option>');
            $('#innercategory_id').html('<option value="">-- Select Subcategory First --</option>');
            return;
        }

        $.get('/admin/get-subcategories/' + categoryId, function(data) {
            subSelect.html('<option value="">-- Select Subcategory --</option>');
            $.each(data, function(k, v) {
                let selected = (selectedSubId && v.id == selectedSubId) ? 'selected' : '';
                subSelect.append('<option value="'+v.id+'" '+selected+'>'+v.name+'</option>');
            });

            // Auto-load innercategories if subcategory already selected
            if (selectedSubId) {
                loadInnercategories(selectedSubId, "{{ old('innercategory_id') ?? ($product->innercategory_id ?? '') }}");
            }
        }).fail(function() {
            subSelect.html('<option value="">-- Error Loading --</option>');
        });
    }

    // === COMMON FUNCTION TO LOAD INNERCATEGORIES ===
    function loadInnercategories(subcategoryId, selectedInnerId = null) {
        let innerSelect = $('#innercategory_id');
        innerSelect.html('<option value="">-- Loading... --</option>');

        if (!subcategoryId) {
            innerSelect.html('<option value="">-- Select Subcategory First --</option>');
            return;
        }

        $.get('/admin/get-innercategories/' + subcategoryId, function(data) {
            innerSelect.html('<option value="">-- Select Innercategory --</option>');
            $.each(data, function(k, v) {
                let selected = (selectedInnerId && v.id == selectedInnerId) ? 'selected' : '';
                innerSelect.append('<option value="'+v.id+'" '+selected+'>'+v.name+'</option>');
            });
        });
    }

    // === ON PAGE LOAD (EDIT PAGE ONLY) ===
    @if(Route::is('admin.products.edit'))
        let catId = "{{ $product->category_id }}";
        let subId = "{{ $product->subcategory_id }}";
        let innerId = "{{ $product->innercategory_id }}";

        if (catId) {
            loadSubcategories(catId, subId);
        }
        if (subId && innerId) {
            // Inner will be loaded via loadSubcategories
        }
    @endif

    // === CATEGORY CHANGE ===
    $('#category_id').change(function() {
        let categoryId = $(this).val();
        loadSubcategories(categoryId);
    });

    // === SUBCATEGORY CHANGE ===
    $('#subcategory_id').change(function() {
        let subId = $(this).val();
        loadInnercategories(subId);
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
