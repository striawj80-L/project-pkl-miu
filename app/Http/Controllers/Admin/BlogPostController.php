<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => BlogPost::query()->with('author')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.form', ['post' => new BlogPost]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['user_id'] = Auth::id();
        $validated['is_published'] = $request->boolean('is_published');

        BlogPost::create($validated);

        return to_route('admin.blog.index')->with('status', 'Artikel berhasil ditambahkan.');
    }

    public function show(BlogPost $blog): RedirectResponse
    {
        return to_route('admin.blog.edit', $blog);
    }

    public function edit(BlogPost $blog): View
    {
        return view('admin.blog.form', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $validated = $request->validate($this->rules($blog));
        $validated['is_published'] = $request->boolean('is_published');

        $blog->update($validated);

        return to_route('admin.blog.index')->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();

        return to_route('admin.blog.index')->with('status', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(?BlogPost $post = null): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:blog_posts,slug,'.$post?->id],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string', 'min:10', 'max:50000'],
            'cover_image_path' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
