@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Manage Subcategories</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card-box mb-30">
                <div class="pd-20 d-flex justify-content-between align-items-center">
                    <h4 class="text-blue h4">All Subcategories</h4>
                    <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
                        Add Subcategory
                    </a>
                </div>

                <div class="pb-20">
                    <table class="data-table table stripe hover nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Parent Category</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subcategories as $sub)
                                <tr>
                                    <td>{{ $sub->id }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ $sub->category->name }}</span>
                                    </td>
                                    <td>{{ $sub->name }}</td>
                                    <td>
                                        <span
                                            class="badge badge-pill {{ $sub->status == 'active' ? 'badge-success' : 'badge-secondary' }}">
                                            {{ ucfirst($sub->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.subcategories.edit', $sub->id) }}"
                                            class="btn btn-sm btn-warning text-white">Edit</a>

                                        <form action="{{ route('admin.subcategories.toggle', $sub->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm {{ $sub->status == 'active' ? 'btn-danger' : 'btn-success' }} text-white"
                                                onclick="return confirm('Change status?')">
                                                {{ $sub->status == 'active' ? 'Deactivate' : 'Activate' }}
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
