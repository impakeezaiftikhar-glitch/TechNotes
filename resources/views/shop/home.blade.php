
@extends('layouts.shop')

@section('title', 'TechNotes Book Store')

@section('content')

<div class="container py-5">

    <!-- Store Introduction -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">TechNotes Book Store</h1>

        <p class="text-muted">
            Explore books on programming, technology and software development.
        </p>
    </div>

    <!-- Book Categories -->
    <div class="row g-4">

        @forelse($categories as $category)

            <div class="col-md-6 col-lg-4">

                <div class="card h-100 border shadow-sm">

                    <div class="card-body p-4 text-center">

                        <i class="bi bi-book-half"
                           style="font-size: 45px; color: #111;"></i>

                        <h4 class="fw-bold mt-3">
                            {{ $category->name }}
                        </h4>

                        <p class="text-muted">
                            {{ $category->description ?? 'Explore books in this category.' }}
                        </p>

                        <a href="{{ route('shop.category', $category->id) }}"
                           class="btn btn-dark">
                            Explore Books
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center">
                <p class="text-muted">No book categories available yet.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
