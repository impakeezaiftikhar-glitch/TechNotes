<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProductController extends Controller
{
    // Show all books
    public function index()
    {
        $products = Product::with('category')->latest()->get();

        return view('admin.products.index', compact('products'));
    }

    // Show add book form
    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    // Save new book
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'book_type' => 'required|in:physical,digital,both',
            'price' => 'required|numeric|min:0',
            'stock' => 'required_if:book_type,physical,both|nullable|integer|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'pdf_file' => 'required_if:book_type,digital,both|nullable|file|mimes:pdf|max:102400',
        ]);

        $data['image'] = $request->file('image')->store('books/covers', 'public');

        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = $request->file('pdf_file')->store('ebooks');
        }

        // Keep the existing database unit field.
        $data['unit'] = 'copy';

        $data['stock'] = $data['stock'] ?? 0;
        $data['status'] = 'active';

        Product::create($data);

        return redirect('/admin/products')
            ->with('success', 'Book added successfully.');
    }

    // Show edit book form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    // Update book
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'book_type' => 'required|in:physical,digital,both',
            'price' => 'required|numeric|min:0',
            'stock' => 'required_if:book_type,physical,both|nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'pdf_file' => 'nullable|file|mimes:pdf|max:20480',
            'preview_file' => 'nullable|file|mimes:pdf|max:10240',
        ]);

        if (
            in_array($data['book_type'], ['digital', 'both']) &&
            !$request->hasFile('pdf_file') &&
            !$product->pdf_file
        ) {
            return back()
                ->withErrors(['pdf_file' => 'Please upload a PDF file for this book.'])
                ->withInput();
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('books/covers', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            if ($product->pdf_file) {
                Storage::delete($product->pdf_file);
            }

            $data['pdf_file'] = $request->file('pdf_file')->store('ebooks');
        }

        if ($request->hasFile('preview_file')) {
    if ($product->preview_file) {
        Storage::disk('public')->delete($product->preview_file);
    }

    $data['preview_file'] = $request->file('preview_file')->store('book-previews', 'public');
}

        if ($data['book_type'] === 'physical') {
            if ($product->pdf_file) {
                Storage::delete($product->pdf_file);
            }

            $data['pdf_file'] = null;
        }

        $data['unit'] = 'copy';
        $data['stock'] = $data['stock'] ?? 0;

        $product->update($data);

        return redirect('/admin/products')
            ->with('success', 'Book updated successfully.');
    }

    // Delete book
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        if ($product->pdf_file) {
            Storage::delete($product->pdf_file);
        }

        $product->delete();

        return redirect('/admin/products')
            ->with('success', 'Book deleted successfully.');
    }
}
