<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()->orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(20)->withQueryString();

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        Post::query()->create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã tạo bài viết.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post);
        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Đã cập nhật bài viết.');
    }

    public function uploadImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(['image' => 'required|image|max:5120']);
        $path = $request->file('image')->store('posts/content', 'public');

        return response()->json(['location' => Storage::disk('public')->url($path)]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        if ($post->thumbnail && str_starts_with($post->thumbnail, 'posts/')) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Đã xóa bài viết.');
    }

    private function validated(Request $request, ?Post $existing): array
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'slug'         => 'nullable|string|max:255',
            'thumbnail'    => 'nullable|image|max:5120',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'status'       => 'required|in:active,off',
            'published_at' => 'nullable|date',
        ]);

        $slug = $data['slug'] ?? null;
        if (! is_string($slug) || $slug === '') {
            $slug = Str::slug($data['title']);
        }
        $data['slug']         = $slug;
        $data['published_at'] = $data['published_at'] ?? now();

        if ($request->hasFile('thumbnail')) {
            if ($existing?->thumbnail && str_starts_with($existing->thumbnail, 'posts/')) {
                Storage::disk('public')->delete($existing->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('posts', 'public');
        } else {
            unset($data['thumbnail']);
        }

        return $data;
    }
}
