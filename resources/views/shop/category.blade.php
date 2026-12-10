@extends('layouts.shop')

@section('title', $category->name . ' - TechNotes Book Store')

@section('content')

<div class="container py-5">

    <!-- Category Heading -->
    <div class="mb-5">
        <h1 class="fw-bold">{{ $category->name }}</h1>
        <p class="text-muted">
            Explore books related to {{ $category->name }}.
        </p>
    </div>

    <!-- Books Grid -->
    <div class="row g-4">

        @forelse($products as $product)

            <div class="col-6 col-md-4 col-lg-3">

                <div class="card h-100 border-0 shadow-sm">

                    <!-- Book Cover -->
                    <a href="{{ url('/shop/book/' . $product->id) }}">
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            class="card-img-top"
                            alt="{{ $product->name }}"
                            style="height: 280px; object-fit: contain; padding: 15px; background: #f8f8f8;">
                    </a>

                    <div class="card-body d-flex flex-column">

                        <!-- Book Type -->
                        <small class="text-muted mb-2">
                            {{ $product->book_type === 'digital' ? 'Digital eBook' : ($product->book_type === 'both' ? 'Physical & Digital' : 'Physical Book') }}
                        </small>

                        <!-- Book Title -->
                        <h6 class="fw-bold">
                            {{ $product->name }}
                        </h6>

                        <!-- Author -->
                        <p class="text-muted small mb-2">
                            By {{ $product->author }}
                        </p>

                        
<!-- Price -->
<h6 class="fw-bold mt-auto">
    Rs. {{ number_format($product->price, 2) }}
</h6>

<!-- Format Selection for Both Books -->
@if($product->book_type === 'both')
    <select class="form-select bookFormat mb-2"
            aria-label="Select book format">
        <option value="">Select Book Format</option>
        <option value="physical">Physical Book</option>
        <option value="digital">Digital eBook</option>
    </select>
@endif

<!-- View Details -->
<a href="{{ url('/shop/book/' . $product->id) }}"
   class="btn btn-dark w-100 mt-2">
    View Details
</a>

<!-- Add to Cart -->
<button type="button"
        class="btn btn-outline-dark w-100 mt-2 add-to-cart-btn"
        data-id="{{ $product->id }}"
        data-name="{{ $product->name }}"
        data-price="{{ $product->price }}"
        data-type="{{ $product->book_type }}">
    <i class="bi bi-cart-plus me-1"></i>
    Add to Cart
</button>


                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">
                <i class="bi bi-book" style="font-size: 50px;"></i>
                <h5 class="mt-3">No Books Available</h5>
                <p class="text-muted">
                    Books in this category will appear here.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
