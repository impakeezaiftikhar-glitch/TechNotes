
@extends('layouts.admin')

@section('title', 'Customer Orders - TechNotes Admin')

@section('content')

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-4">Customer Orders</h2>






<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted mb-2">
                    <i class="bi bi-cart3 me-2"></i>Total Orders
                </div>
                <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted mb-2">
                    <i class="bi bi-clock me-2"></i>Pending Orders
                </div>
                <h3 class="fw-bold mb-0">{{ $pendingOrders }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted mb-2">
                    <i class="bi bi-check-circle me-2"></i>Confirmed Orders
                </div>
                <h3 class="fw-bold mb-0">{{ $confirmedOrders }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted mb-2">
                    <i class="bi bi-box-seam me-2"></i>Delivered Orders
                </div>
                <h3 class="fw-bold mb-0">{{ $deliveredOrders }}</h3>
            </div>
        </div>
    </div>

</div>

<form action="{{ route('admin.orders.index') }}" method="GET" class="mb-4">
    <div class="row align-items-end g-2">
        <div class="col-md-4">
            <label class="form-label fw-bold">Filter Orders by Status</label>

            <select name="status" class="form-select">
                <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All Orders</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <div class="col-md-auto">
            <button type="submit" class="btn btn-dark">Apply Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>


    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Books</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->email }}</td>
                                <td>{{ $order->phone }}</td>
                                <td>{{ $order->items->count() }}</td>
                                <td>Rs. {{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="badge bg-warning text-dark text-center"
      style="width: 85px; display: inline-block;">
    {{ ucfirst($order->status) }}
</span>
                                </td>

                                <td class="text-center">
    <a href="{{ route('admin.orders.show', $order->id) }}"
       class="btn btn-sm btn-outline-dark">
        <i class="bi bi-eye"></i>
    </a>
</td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    No orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
