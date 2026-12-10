@extends('layouts.admin')

@section('title', 'Add New Book - TechNotes Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h1 class="admin-page-title">Add New Book</h1>
        <p class="admin-subtitle">Add a new book to your TechNotes bookstore.</p>
    </div>

    <a href="{{ url('/admin/products') }}" class="btn btn-outline-dark">
        <i class="bi bi-arrow-left me-1"></i>
        Back to Books
    </a>

</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="admin-form-card">

    <form action="{{ url('/admin/products') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- Book Title -->
        <div class="mb-3">
            <label class="form-label">Book Title</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}" required>
        </div>

        <!-- Author -->
        <div class="mb-3">
            <label class="form-label">Author Name</label>
            <input type="text" name="author" class="form-control"
                   value="{{ old('author') }}" required>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="form-label">Book Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Book Description</label>
            <textarea name="description" class="form-control"
                      rows="4">{{ old('description') }}</textarea>
        </div>

        <!-- Book Type -->
        <div class="mb-3">
            <label class="form-label">Book Type</label>
            <select name="book_type" id="bookType" class="form-select" required>

                <option value="physical"
                    {{ old('book_type', 'physical') == 'physical' ? 'selected' : '' }}>
                    Physical Book
                </option>

                <option value="digital"
                    {{ old('book_type') == 'digital' ? 'selected' : '' }}>
                    Digital Book (PDF)
                </option>

                <option value="both"
                    {{ old('book_type') == 'both' ? 'selected' : '' }}>
                    Both Physical and Digital
                </option>

            </select>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">Price (Rs.)</label>
            <input type="number" name="price" class="form-control"
                   value="{{ old('price') }}" min="0" step="0.01" required>
        </div>

        <!-- Stock -->
        <div class="mb-3" id="stockField">
            <label class="form-label">Physical Book Stock Quantity</label>
            <input type="number" name="stock" id="stockInput"
                   class="form-control"
                   value="{{ old('stock', 0) }}" min="0">
        </div>

        <!-- Book Cover -->
        <div class="mb-3">
            <label class="form-label">Book Cover Image</label>
            <input type="file" name="image" class="form-control"
                   accept="image/jpeg,image/png,image/webp" required>
            <small class="text-muted">Allowed: JPG, PNG, WEBP. Maximum 2 MB.</small>
        </div>

        <!-- PDF -->
        <div class="mb-4" id="pdfField">
            <label class="form-label">Book PDF File</label>
            <input type="file" name="pdf_file" id="pdfInput"
                   class="form-control" accept=".pdf,application/pdf">
            <small class="text-muted">PDF only. Maximum 20 MB.</small>
        </div>

        <button type="submit" class="admin-btn">
            <i class="bi bi-plus-lg me-1"></i>
            Add Book
        </button>

    </form>

</div>

<script>
    const bookType = document.getElementById('bookType');
    const stockField = document.getElementById('stockField');
    const stockInput = document.getElementById('stockInput');
    const pdfField = document.getElementById('pdfField');
    const pdfInput = document.getElementById('pdfInput');

    function updateBookFields() {

        const type = bookType.value;

        stockField.style.display =
            (type === 'physical' || type === 'both') ? 'block' : 'none';

        stockInput.required =
            (type === 'physical' || type === 'both');

        pdfField.style.display =
            (type === 'digital' || type === 'both') ? 'block' : 'none';

        pdfInput.required =
            (type === 'digital' || type === 'both');
    }

    bookType.addEventListener('change', updateBookFields);

    updateBookFields();
</script>

@endsection
