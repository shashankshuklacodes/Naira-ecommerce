
@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Manage Innercategories</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card-box mb-30">
                <div class="pd-20 d-flex justify-content-between align-items-center">
                    <h4 class="text-blue h4">All Innercategories</h4>
                    <a href="{{ route('admin.innercategories.create') }}" class="btn btn-primary">
                        Add Innercategory
                    </a>
                </div>

                <div class="pb-20">
                    <table class="data-table table stripe hover nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Subcategory</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($innercategories as $inner)
                                <tr>
                                    <td>{{ $inner->id }}</td>
                                    <td><span class="badge badge-primary">{{ $inner->subcategory->category->name }}</span>
                                    </td>
                                    <td><span class="badge badge-info">{{ $inner->subcategory->name }}</span></td>
                                    <td>{{ $inner->name }}</td>
                                    <td>
                                        <span
                                            class="badge badge-pill {{ $inner->status == 'active' ? 'badge-success' : 'badge-secondary' }}">
                                            {{ ucfirst($inner->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.innercategories.edit', $inner->id) }}"
                                            class="btn btn-sm btn-warning text-white">Edit</a>

                                        <form action="{{ route('admin.innercategories.toggle', $inner->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm {{ $inner->status == 'active' ? 'btn-danger' : 'btn-success' }} text-white"
                                                onclick="return confirm('Change status?')">
                                                {{ $inner->status == 'active' ? 'Deactivate' : 'Activate' }}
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
