<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'posts' => BlogPost::query()
                ->with('author')
                ->where('is_published', true)
                ->latest()
                ->paginate(9),
        ]);
    }

    public function show(string $slug): View
    {
        $post = BlogPost::query()
            ->with('author')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('blog.show', compact('post'));
    }
}
