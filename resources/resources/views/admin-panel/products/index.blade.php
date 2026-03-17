@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20">
            <h4 class="mb-4">Product List</h4>

            <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">+ Add Product</a>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>SKU</th>
                            <th>Description</th>
                            <th>Price (₹)</th>
                            <th>Material</th>
                            <th>Features</th>
                            <th>Colors</th>
                            <th>Sizes</th>
                            <th>Thumbnail</th>
                            <th>Images</th>
                            <th>Category</th> <!-- ADDED -->
                            <th>Subcategory</th> <!-- ADDED -->
                            <th>Innercategory</th> <!-- ADDED -->
                            <th>Stock</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th>Slug</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody class="text-center">
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->sku }}</td>
                                <td>{{ Str::limit($product->description, 50) }}</td>
                                <td>{{ number_format($product->price, 2) }}</td>
                                <td>{{ $product->material ?? '-' }}</td>

                                <td>
                                    @if ($product->features)
                                        @foreach (json_decode($product->features, true) as $feature)
                                            <span class="badge bg-info text-dark mb-1">{{ $feature }}</span><br>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($product->colors)
                                        @foreach (json_decode($product->colors, true) as $color)
                                            <div class="d-flex align-items-center justify-content-center mb-1">
                                                <span class="color-preview"
                                                    style="background-color: {{ $color['code'] }}"></span>
                                                <small>{{ $color['name'] }}</small>
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($product->sizes)
                                        @foreach (json_decode($product->sizes, true) as $size)
                                            <span class="badge bg-secondary mb-1">{{ $size }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($product->thumbnail)
                                        <img src="{{ asset('storage/' . $product->thumbnail) }}" width="60"
                                            height="60" style="object-fit: cover; border-radius: 6px;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($product->images)
                                        @foreach (json_decode($product->images, true) as $img)
                                            <img src="{{ asset('storage/' . $img) }}" width="40" height="40"
                                                style="object-fit: cover; border-radius: 6px; margin:2px;">
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <!-- ADDED -->
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>{{ $product->subcategory->name ?? '-' }}</td>
                                <td>{{ $product->innercategory->name ?? '-' }}</td>

                                <td>{{ $product->stock ?? '-' }}</td>
                                <td>{{ $product->gender ?? '-' }}</td>

                                <td>
                                    @if ($product->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>{{ $product->slug }}</td>

                                <td class="text-center">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                        class="btn btn-sm btn-warning mb-2">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                        class="deleteForm">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-danger deleteBtn">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="19" class="text-center text-muted">No products found</td> <!-- Colspan +3 -->
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- SweetAlert Delete --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.deleteBtn');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    let form = this.closest('.deleteForm');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "This action cannot be undone!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    {{-- Color Preview Style --}}
    <style>
        .color-preview {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: inline-block;
            border: 1px solid #aaa;
            margin-right: 6px;
        }
    </style>
@endsection
