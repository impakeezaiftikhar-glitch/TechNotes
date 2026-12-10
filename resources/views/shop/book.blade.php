
@extends('layouts.shop')

@section('title', $product->name . ' - TechNotes Book Store')

@section('content')

<div class="container py-5">

    <div class="row g-5">

        <!-- Book Cover -->
        <div class="col-md-5">
            <div class="bg-light rounded p-4 text-center">
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="img-fluid"
                    style="max-height: 480px; object-fit: contain;"
                >
            </div>
        </div>

        <!-- Book Information -->
        <div class="col-md-7">

            <p class="text-muted mb-2">
                {{ $product->category->name }}
            </p>

            <h1 class="fw-bold mb-3">
                {{ $product->name }}
            </h1>

            <p class="text-muted">
                By {{ $product->author }}
            </p>

            <h3 class="fw-bold my-4">
                Rs. {{ number_format($product->price, 2) }}
            </h3>

            <span class="badge bg-dark mb-4">
                {{ $product->book_type === 'digital'
                    ? 'Digital eBook'
                    : ($product->book_type === 'both'
                        ? 'Physical & Digital'
                        : 'Physical Book') }}
            </span>

            <hr>

            <h5 class="fw-bold mb-3">Book Description</h5>

            <p class="text-muted" style="line-height: 1.8;">
                {{ $product->description }}
            </p>

            @if(in_array($product->book_type, ['physical', 'both']))
                <p class="text-muted">
                    <strong>Available Stock:</strong>
                    {{ $product->stock }} copies
                </p>
            @endif

            
@if($product->book_type === 'both')
    <div class="mb-3">
        <label class="form-label fw-semibold">Select Book Format</label>

        <select class="form-select" id="bookFormat">
            <option value="">Choose Format</option>
            <option value="physical">Physical Book</option>
            <option value="digital">Digital Book</option>
        </select>
    </div>
@endif

<button
    type="button"
    class="btn btn-dark btn-lg mt-3 add-to-cart-btn"
    data-id="{{ $product->id }}"
    data-name="{{ $product->name }}"
    data-price="{{ $product->price }}"
    data-type="{{ $product->book_type }}"
    @if($product->book_type === 'physical' && $product->stock <= 0)
        disabled
    @endif
>
    <i class="bi bi-cart-plus me-2"></i>
    Add to Cart
</button>


        </div>

    </div>


    @if($product->preview_file)
    <div class="mt-5">
        <hr>

        <h3 class="fw-bold mb-3">Book Preview</h3>

        <p class="text-muted">
            Read a few pages before purchasing this book
        </p>

        <iframe
            src="{{ asset('storage/' . $product->preview_file) }}"
            width="100%"
            height="650px"
            style="border: 1px solid #ddd; border-radius: 8px;"
            title="Book Preview">
        </iframe>
    </div>
@endif

</div>

@endsection
