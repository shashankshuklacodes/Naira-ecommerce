
@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Add Innercategory</h2>
            </div>

            <div class="card-box mb-30">
                <div class="pd-20">
                    <form action="{{ route('admin.innercategories.store') }}" method="POST">
                        @csrf

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Category</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="category_id" id="category_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach (\App\Models\Category::where('status', 'active')->get() as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-sm-12 col-md-2 col-form-label">Subcategory</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="subcategory_id" id="subcategory_id" class="form-control" required>
                                    <option value="">-- Select Category First --</option>
                                </select>
                            </div>
                        </div>

                        <!-- Innercategory Name -->
                        <div class="form-group row mt-3">
                            <label class="col-sm-12 col-md-2 col-form-label">Name</label>
                            <div class="col-sm-12 col-md-10">
                                <input type="text" name="name" class="form-control"
                                    placeholder="Enter innercategory name" required>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="form-group row mt-3">
                            <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="status" class="form-control" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-4">
                            <div class="col-sm-12 text-end">
                                <a href="{{ route('admin.innercategories.index') }}" class="btn btn-secondary">Back</a>
                                <button type="submit" class="btn btn-success">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- create.blade.php mein AJAX URL --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#category_id').change(function() {
                let categoryId = $(this).val();
                let subcategorySelect = $('#subcategory_id');

                if (!categoryId) {
                    subcategorySelect.html('<option value="">-- Select Category First --</option>');
                    return;
                }

                subcategorySelect.html('<option value="">-- Loading... --</option>');

                $.ajax({
                    url: "{{ route('admin.get-subcategories', ':id') }}".replace(':id', categoryId),
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        subcategorySelect.html(
                            '<option value="">-- Select Subcategory --</option>');
                        if (data.length > 0) {
                            $.each(data, function(key, value) {
                                subcategorySelect.append('<option value="' + value.id +
                                    '">' + value.name + '</option>');
                            });
                        } else {
                            subcategorySelect.html(
                                '<option value="">-- No Subcategories --</option>');
                        }
                    },
                    error: function() {
                        subcategorySelect.html('<option value="">-- Error Loading --</option>');
                    }
                });
            });
        });
    </script>
@endsection
