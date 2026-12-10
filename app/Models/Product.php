<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'vendor_id',
        'name',
        'author',
        'description',
        'price',
        'stock',
        'unit',
        'book_type',
        'image',
        'pdf_file',
        'preview_file',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
