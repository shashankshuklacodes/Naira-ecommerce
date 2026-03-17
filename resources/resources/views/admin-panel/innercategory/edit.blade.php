
@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Edit Innercategory</h2>
            </div>

            <div class="card-box mb-30">
                <div class="pd-20">
                    <form action="{{ route('admin.innercategories.update', $innercategory->id) }}" method="POST">
                        @csrf @method('PUT')

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Subcategory</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="subcategory_id" class="form-control" required>
                                    @foreach ($subcategories as $sub)
                                        <option value="{{ $sub->id }}"
                                            {{ $innercategory->subcategory_id == $sub->id ? 'selected' : '' }}>
                                            {{ $sub->category->name }} → {{ $sub->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-sm-12 col-md-2 col-form-label">Name</label>
                            <div class="col-sm-12 col-md-10">
                                <input type="text" name="name" class="form-control" value="{{ $innercategory->name }}"
                                    required>
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-sm-12 col-md-2 col-form-label">Status</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="status" class="form-control" required>
                                    <option value="active" {{ $innercategory->status == 'active' ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="inactive" {{ $innercategory->status == 'inactive' ? 'selected' : '' }}>
                                        Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-4">
                            <div class="col-sm-12 text-end">
                                <a href="{{ route('admin.innercategories.index') }}" class="btn btn-secondary">Back</a>
                                <button type="submit" class="btn btn-warning">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
