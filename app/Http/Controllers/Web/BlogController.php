<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published()->with(['category', 'author']);

        if ($catSlug = $request->input('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug));
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderByDesc('published_at')->paginate(9)->withQueryString();
        $categories = BlogCategory::where('is_active', true)->get();

        return view('pages.blog.index', compact('posts', 'categories'));
    }

    public function show(string $slug)
    {
        $post = BlogPost::published()->with(['category', 'author'])->where('slug', $slug)->firstOrFail();
        BlogPost::withoutTimestamps(fn () => $post->increment('view_count'));

        $recentPosts = BlogPost::published()->where('id', '!=', $post->id)->orderByDesc('published_at')->limit(3)->get();

        return view('pages.blog.show', compact('post', 'recentPosts'));
    }
}
