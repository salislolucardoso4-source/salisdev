<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::with('category')->latest('published_at')->latest()->paginate(15);
        return view('admin.blog.posts.index', compact('posts'));
    }

    public function create(): View
    {
        $categories = BlogCategory::orderBy('sort_order')->get();
        return view('admin.blog.posts.form', [
            'post' => new BlogPost(['is_published' => true, 'read_time_minutes' => 5]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['tags'] = $this->parseTags($request->input('tags_csv', ''));
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? now() : null;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('blog', 'public');
        }

        BlogPost::create($data);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog article created.');
    }

    public function edit(BlogPost $blog_post): View
    {
        $categories = BlogCategory::orderBy('sort_order')->get();
        return view('admin.blog.posts.form', [
            'post' => $blog_post,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, BlogPost $blog_post): RedirectResponse
    {
        $data = $this->validatePost($request);
        $data['tags'] = $this->parseTags($request->input('tags_csv', ''));
        $data['is_published'] = $request->boolean('is_published');
        if ($data['is_published'] && ! $blog_post->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('cover_image')) {
            if ($blog_post->cover_image) {
                Storage::disk('public')->delete($blog_post->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('blog', 'public');
        }

        $blog_post->update($data);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog article updated.');
    }

    public function destroy(BlogPost $blog_post): RedirectResponse
    {
        if ($blog_post->cover_image) {
            Storage::disk('public')->delete($blog_post->cover_image);
        }

        $blog_post->delete();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog article deleted.');
    }

    protected function validatePost(Request $request): array
    {
        return $request->validate([
            'blog_category_id' => ['required', 'exists:blog_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'excerpt' => ['required', 'string', 'max:600'],
            'content' => ['required', 'string'],
            'read_time_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
            'cover_image' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    protected function parseTags(string $csv): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $csv))));
    }

    protected function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (BlogPost::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
