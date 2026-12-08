<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'content' => ['required', 'string', 'min:10', 'max:2000'],
            'company' => ['nullable', 'string', 'max:160'],
        ]);

        if (isset($validated['product_id'])) {
            abort_unless(
                Product::query()
                    ->whereKey($validated['product_id'])
                    ->where('is_published', true)
                    ->exists(),
                404,
            );
        }

        $request->user()->testimonials()->create([
            ...$validated,
            'status' => 'pending',
        ]);

        return to_route('product')->with('status', 'Testimoni Anda sudah dikirim dan menunggu persetujuan admin.');
    }
}
