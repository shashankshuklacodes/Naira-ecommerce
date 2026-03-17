
@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Manage Categories</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card-box mb-30">
                <div class="pd-20 d-flex justify-content-between align-items-center">
                    <h4 class="text-blue h4">All Categories</h4>
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
                        Add Category
                    </a>
                </div>

                <div class="pb-20">
                    <table class="data-table table stripe hover nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th class="datatable-nosort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        <span
                                            class="badge badge-pill {{ $category->status == 'active' ? 'badge-success' : 'badge-secondary' }}">
                                            {{ ucfirst($category->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-warning text-white">
                                            Edit
                                        </a>

                                        <!-- TOGGLE STATUS BUTTON -->
                                        <form action="{{ route('admin.categories.toggle', $category->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm {{ $category->status == 'active' ? 'btn-danger' : 'btn-success' }} text-white"
                                                onclick="return confirm('Change status to {{ $category->status == 'active' ? 'Inactive' : 'Active' }}?')">
                                                {{ $category->status == 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
