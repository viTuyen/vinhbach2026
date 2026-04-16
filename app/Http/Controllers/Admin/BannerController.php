<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()->with(['buttonCategory', 'buttonProduct'])->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $products = Product::query()->orderBy('name')->get();

        return view('admin.banners.create', compact('categories', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        Banner::query()->create($data);

        return redirect()->route('admin.banners.index')->with('success', 'Đã tạo banner.');
    }

    public function edit(Banner $banner): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $products = Product::query()->orderBy('name')->get();

        return view('admin.banners.edit', compact('banner', 'categories', 'products'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->validated($request, $banner);
        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Đã cập nhật banner.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        if ($banner->image && str_starts_with($banner->image, 'banners/')) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($banner->image);
        }
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Đã xóa banner.');
    }

    private function validated(Request $request, ?Banner $existing = null): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:5120', // file upload, max 5MB
            'button_type' => 'required|in:none,order,explore,promotion',
            'button_category_id' => 'nullable|exists:categories,id',
            'button_product_id' => 'nullable|exists:products,id',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if replacing
            if ($existing?->image && str_starts_with($existing->image, 'banners/')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('banners', 'public');
        } else {
            // Keep existing image path
            unset($data['image']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['button_type'] !== 'order') {
            $data['button_category_id'] = null;
        }
        if ($data['button_type'] !== 'explore') {
            $data['button_product_id'] = null;
        }

        return $data;
    }
}
