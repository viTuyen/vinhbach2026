<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->visible()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('shop.posts.index', compact('posts'));
    }

    public function show(string $slug): View
    {
        $post = Post::query()->visible()->where('slug', $slug)->firstOrFail();

        return view('shop.posts.show', compact('post'));
    }
}
