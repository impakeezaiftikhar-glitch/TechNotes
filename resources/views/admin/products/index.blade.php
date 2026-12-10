@extends('layouts.admin')

@section('title', 'Manage Books - TechNotes Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h1 class="admin-page-title">Manage Books</h1>
        <p class="admin-subtitle">View and manage your bookstore inventory.</p>
    </div>

    <a href="{{ url('/admin/products/create') }}" class="admin-btn">
        <i class="bi bi-plus-lg me-1"></i>
        Add New Book
    </a>

</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="admin-panel">

    <div class="table-responsive">

        <table class="table table-hover admin-table mb-0">

            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Book Type</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>PDF</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($products as $product)

                    <tr>

                        <!-- Cover -->
                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     width="55" height="70"
                                     style="object-fit: cover;">
                            @else
                                <span class="text-muted">No Cover</span>
                            @endif
                        </td>

                        <!-- Title -->
                        <td class="fw-semibold">
                            {{ $product->name }}
                        </td>

                        <!-- Author -->
                        <td>{{ $product->author }}</td>

                        <!-- Category -->
                        <td>{{ $product->category->name ?? 'N/A' }}</td>

                        <!-- Book Type -->
                        <td>
                            @if ($product->book_type === 'physical')
                                Physical
                            @elseif ($product->book_type === 'digital')
                                Digital PDF
                            @else
                                Both
                            @endif
                        </td>

                        <!-- Price -->
                        <td>Rs. {{ number_format($product->price, 2) }}</td>

                        <!-- Stock -->
                        <td>
                            @if ($product->book_type === 'digital')
                                N/A
                            @else
                                {{ $product->stock }}
                            @endif
                        </td>

                        <!-- PDF Status -->
                        <td>
                            @if ($product->pdf_file)
                                <span class="text-success">
                                    <i class="bi bi-check-circle-fill"></i> Uploaded
                                </span>
                            @else
                                <span class="text-muted">Not uploaded</span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <a href="{{ url('/admin/products/' . $product->id . '/edit') }}"
                                   class="btn btn-sm btn-dark"
                                   title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>

                                <form action="{{ url('/admin/products/' . $product->id) }}"
      method="POST"
      onsubmit="return confirmDelete(this);">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Delete">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            No books added yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>
function confirmDelete(form) {

    Swal.fire({
        title: 'Are you sure?',
        text: 'Are you sure you want to delete this book?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#000000',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {

        if (result.isConfirmed) {
            form.submit();
        }

    });

    return false;
}
</script>

@endsection
