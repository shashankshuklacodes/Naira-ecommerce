@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="title pb-20">
                <h2 class="h3 mb-0">Manage Orders</h2>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card-box mb-30">
                <div class="pd-20 d-flex justify-content-between align-items-center">
                    <h4 class="text-blue h4">All Orders</h4>
                </div>
                <div class="pb-20">
                    <table class="data-table table stripe hover nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Order ID</th>
                                <th>Order Date</th>
                                <th>Total Items</th>
                                <th>Grand Total</th>
                                <th>Status</th>
                                <th class="datatable-nosort">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach($orders as $orderId => $item)
                                @php
                                    $first = $item->first();
                                    $totalAmount = $item->sum(fn($i) => $i->product_price * $i->quantity);
                                    $totalProducts = $item->count();
                                    $status = ucwords(str_replace('_', ' ', $first->status));
                                @endphp
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $orderId }}</td>
                                    <td>Placed on {{ $first->created_at->format('d M Y, h:i A') }}</td>
                                    <td>{{ $totalProducts }} item(s)</td>
                                    <td>₹{{ number_format($totalAmount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-pill badge-success">
                                            {{ $status }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.order.details', obfuscateId($orderId)) }}" class="btn btn-sm btn-warning text-white">
                                            Order Details
                                        </a>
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