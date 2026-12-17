<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with(['category', 'author'])->latest()->paginate(15);
        $categories = BlogCategory::all();
        return view('admin.blog.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = BlogCategory::where('is_active', true)->get();
        return view('admin.blog.form', [
            'post' => new BlogPost(['status' => 'published']),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $data['author_id'] = Auth::id();
        $post = BlogPost::create($data);
        ActivityLog::record('blog_created', $post);
        return redirect()->route('admin.blog.index')->with('success', 'Blog yazısı kaydedildi.');
    }

    public function edit(BlogPost $blog)
    {
        $categories = BlogCategory::where('is_active', true)->get();
        return view('admin.blog.form', ['post' => $blog, 'categories' => $categories]);
    }

    public function update(Request $request, BlogPost $blog)
    {
        $data = $this->validatePost($request, $blog->id);
        $blog->update($data);
        ActivityLog::record('blog_updated', $blog);
        return redirect()->route('admin.blog.index')->with('success', 'Blog yazısı güncellendi.');
    }

    public function destroy(BlogPost $blog)
    {
        ActivityLog::record('blog_deleted', $blog);
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Blog yazısı silindi.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = true;
        BlogCategory::create($data);
        return back()->with('success', 'Blog kategorisi eklendi.');
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:blog_posts,slug,' . $ignoreId],
            'category_id' => ['nullable', 'exists:blog_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'content' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'tags_text' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['title']);
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if ($request->hasFile('image_file')) {
            $data['image'] = '/storage/' . SiteImage::store($request->file('image_file'), 'blog');
        }
        if (!empty($data['tags_text'])) {
            $data['tags'] = array_values(array_filter(array_map('trim', explode(',', $data['tags_text']))));
        }

        unset($data['image_file'], $data['tags_text']);
        return $data;
    }
}
