<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    // Display bookstore homepage
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        return view('shop.home', compact('categories'));
    }

    // Display books of selected category
    public function category($id)
    {
        $category = Category::findOrFail($id);

        $products = Product::where('category_id', $category->id)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereIn('book_type', ['digital', 'both'])
                    ->orWhere(function ($physicalQuery) {
                        $physicalQuery->where('book_type', 'physical')
                            ->where('stock', '>', 0);
                    });
            })
            ->latest()
            ->get();

        return view('shop.category', compact('category', 'products'));
    }


    // Display details of a selected book
    public function book($id)
    {
        $product = Product::where('status', 'active')
            ->findOrFail($id);

        return view('shop.book', compact('product'));
    }

}
