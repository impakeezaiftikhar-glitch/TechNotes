@extends('layouts.admin')

@section('title', 'Edit Book - TechNotes Admin')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h1 class="admin-page-title">Edit Book</h1>
        <p class="admin-subtitle">Update book information and files.</p>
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

    <form action="{{ url('/admin/products/' . $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Book Title -->
        <div class="mb-3">
            <label class="form-label">Book Title</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $product->name) }}" required>
        </div>

        <!-- Author -->
        <div class="mb-3">
            <label class="form-label">Author Name</label>
            <input type="text" name="author" class="form-control"
                   value="{{ old('author', $product->author) }}" required>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="form-label">Book Category</label>
            <select name="category_id" class="form-select" required>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label class="form-label">Book Description</label>
            <textarea name="description" class="form-control"
                      rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <!-- Book Type -->
        <div class="mb-3">
            <label class="form-label">Book Type</label>
            <select name="book_type" id="bookType" class="form-select" required>

                <option value="physical"
                    {{ old('book_type', $product->book_type) == 'physical' ? 'selected' : '' }}>
                    Physical Book
                </option>

                <option value="digital"
                    {{ old('book_type', $product->book_type) == 'digital' ? 'selected' : '' }}>
                    Digital Book (PDF)
                </option>

                <option value="both"
                    {{ old('book_type', $product->book_type) == 'both' ? 'selected' : '' }}>
                    Both Physical and Digital
                </option>

            </select>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">Price (Rs.)</label>
            <input type="number" name="price" class="form-control"
                   value="{{ old('price', $product->price) }}"
                   min="0" step="0.01" required>
        </div>

        <!-- Stock -->
        <div class="mb-3" id="stockField">
            <label class="form-label">Physical Book Stock Quantity</label>
            <input type="number" name="stock" id="stockInput"
                   class="form-control"
                   value="{{ old('stock', $product->stock) }}" min="0">
        </div>

        <!-- Current Cover -->
        <div class="mb-3">
            <label class="form-label">Current Book Cover</label>

            @if ($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         width="120" height="150"
                         style="object-fit: cover;">
                </div>
            @else
                <p class="text-muted">No cover image available.</p>
            @endif
        </div>

        <!-- New Cover -->
        <div class="mb-3">
            <label class="form-label">Change Book Cover (Optional)</label>
            <input type="file" name="image" class="form-control"
                   accept="image/jpeg,image/png,image/webp">
        </div>

        <!-- Current PDF -->
        <div class="mb-3" id="currentPdf">

            <label class="form-label">Current PDF File</label>

            @if ($product->pdf_file)
                <p class="text-success mb-0">
                    <i class="bi bi-file-earmark-pdf"></i>
                    PDF uploaded
                </p>
            @else
                <p class="text-muted mb-0">No PDF uploaded.</p>
            @endif

        </div>

        <!-- New PDF -->
        <div class="mb-4" id="pdfField">

            <label class="form-label">Upload / Replace PDF File</label>

            <input type="file" name="pdf_file" id="pdfInput"
                   class="form-control" accept=".pdf,application/pdf">

            <small class="text-muted">
                PDF only. Maximum 20 MB. Leave empty to keep the existing PDF.
            </small>

        </div>

        <!-- Current Preview PDF -->
<div class="mb-3">

    <label class="form-label">Current Book Preview</label>

    @if ($product->preview_file)
        <p class="text-success mb-0">
            <i class="bi bi-file-earmark-pdf"></i>
            Preview PDF uploaded
        </p>
    @else
        <p class="text-muted mb-0">No preview uploaded yet.</p>
    @endif

</div>

<!-- Upload Preview PDF -->
<div class="mb-4">

    <label class="form-label">Upload Book Preview (Selected Pages)</label>

    <input type="file" name="preview_file"
           class="form-control" accept=".pdf,application/pdf">

    <small class="text-muted">
        PDF only. Maximum 10 MB. Leave empty to keep the existing preview.
    </small>

</div>

        <button type="submit" class="admin-btn">
            <i class="bi bi-check-lg me-1"></i>
            Update Book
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

        pdfInput.required = false;
    }

    bookType.addEventListener('change', updateBookFields);

    updateBookFields();
</script>

@endsection
