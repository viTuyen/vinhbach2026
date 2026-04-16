<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()
            ->with(['buttonCategory', 'buttonProduct'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        $categories = Category::query()->orderBy('name')->get();
        $featuredProducts = Product::query()
            ->with('category')
            ->where('is_featured', true)
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('shop.home', compact('banners', 'categories', 'featuredProducts'));
    }
}
