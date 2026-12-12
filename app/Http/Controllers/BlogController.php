<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = BlogCategory::withCount(['posts' => fn ($q) => $q->where('is_published', true)])
            ->orderBy('sort_order')
            ->get();

        $activeCategorySlug = $request->query('category');
        $search = trim((string) $request->query('q', ''));

        $postsQuery = BlogPost::with('category')
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($activeCategorySlug) {
            $postsQuery->whereHas('category', fn ($q) => $q->where('slug', $activeCategorySlug));
        }

        if ($search !== '') {
            $postsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $postsQuery->paginate(9)->withQueryString();

        return view('blog.index', compact('categories', 'posts', 'activeCategorySlug', 'search'));
    }

    public function show(string $slug): View
    {
        $post = BlogPost::with('category')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $post->increment('views');

        $relatedPosts = BlogPost::with('category')
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->where('blog_category_id', $post->blog_category_id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
