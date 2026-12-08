<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('product-dan-testimoni', [
            'products' => Product::query()
                ->where('is_published', true)
                ->orderBy('sort_order')
                ->orderBy('title')
                ->get(),
            'testimonials' => Testimonial::query()
                ->with(['author', 'product'])
                ->where('status', 'approved')
                ->latest()
                ->get(),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_published, 404);

        return view('products.show', compact('product'));
    }
}
