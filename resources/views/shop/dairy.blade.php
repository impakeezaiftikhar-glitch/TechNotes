
@extends('layouts.shop')

@section('title', 'Dairy Products - TechNotes Shop')

@section('content')

@include('shop.partials.mini-cart')

<div class="container py-5">

    <h1 class="fw-bold mb-2">Dairy Products</h1>
    <p class="text-muted mb-4">Explore our fresh dairy products.</p>

    <div class="row g-4">

        @forelse ($products as $product)

            <div class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">

                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="card-img-top"
                         alt="{{ $product->name }}"
                         style="height: 200px; object-fit: cover;">

                    <div class="card-body text-center">

                        <h5 class="fw-bold">{{ $product->name }}</h5>

                        <p class="fw-semibold">
                            Rs. {{ number_format($product->price, 2) }} / {{ $product->unit }}
                        </p>

                        <button class="btn btn-dark w-100 add-to-cart-btn"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}">
                            Add to Cart
                        </button>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <p class="text-muted">No dairy products available right now.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
