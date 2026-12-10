
@extends('layouts.admin')

@section('title', 'Order Details - TechNotes Admin')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        {{ $errors->first() }}
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="admin-page-title">Order #{{ $order->id }}</h1>
        <p class="admin-subtitle">View customer and order information.</p>
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Orders
    </a>
</div>

<div class="row g-4">

    <!-- Customer Details -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Customer Information</h5>

                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Phone:</strong> {{ $order->phone }}</p>
                <p><strong>Address:</strong> {{ $order->address }}</p>
                <p><strong>City:</strong> {{ $order->city }}</p>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Order Summary</h5>

                <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                <p><strong>Payment:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>
                
<p><strong>Current Status:</strong>
    <span class="badge bg-warning text-dark">
        {{ ucfirst($order->status) }}
    </span>
</p>

<hr>

<form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
    @csrf

    <label class="form-label fw-bold">Update Order Status</label>

    <select name="status" class="form-select mb-3" required>
        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
    </select>

    <button type="submit" class="btn btn-dark">
        Update Status
    </button>
</form>

            </div>
        </div>
    </div>

</div>

<!-- Purchased Books -->
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">Purchased Books</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Book Name</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->unit }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rs. {{ number_format($item->price, 2) }}</td>
                            <td>Rs. {{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        <div class="text-end mt-3">
            <p>Subtotal: Rs. {{ number_format($order->subtotal, 2) }}</p>
            <p>Delivery Charges: Rs. {{ number_format($order->delivery_charges, 2) }}</p>
            <h5 class="fw-bold">
                Grand Total: Rs. {{ number_format($order->total, 2) }}
            </h5>
        </div>

    </div>
</div>

@endsection
