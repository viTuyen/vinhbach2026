<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('name')->get();

        $query = Product::query()->with('category')->orderByDesc('id');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->string('search') . '%');
        }

        $total = (clone $query)->count();
        $products = $query->paginate(25)->withQueryString();

        return view('admin.products.index', compact('products', 'categories', 'total'));
    }

    public function uploadImage(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate(['image' => 'required|image|max:5120']);
        $path = $request->file('image')->store('products/content', 'public');

        return response()->json(['location' => Storage::disk('public')->url($path)]);
    }

    public function toggleFeatured(Product $product): \Illuminate\Http\JsonResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return response()->json(['is_featured' => $product->is_featured]);
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã tạo sản phẩm.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteProductImages($product);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm.');
    }

    private function validated(Request $request, ?Product $existing): array
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'name'           => 'required|string|max:255',
            'slug'           => 'nullable|string|max:255',
            'price'          => 'nullable|integer|min:0',
            'original_price' => 'nullable|integer|min:0',
            'image'          => 'nullable|image|max:5120',
            'extra_images'   => 'nullable|array|max:10',
            'extra_images.*' => 'image|max:5120',
            'removed_images' => 'nullable|string',
            'rating'         => 'nullable|integer|min:1|max:5',
            'reviews'        => 'nullable|integer|min:0',
            'discount'       => 'nullable|integer|min:0|max:100',
            'stock'          => 'nullable|integer|min:0',
            'description'    => 'nullable|string',
            'ingredients'    => 'nullable|string',
            'usage'          => 'nullable|string',
        ]);

        // Slug
        $slug = $data['slug'] ?? null;
        if (! is_string($slug) || $slug === '') {
            $slug = Str::slug($data['name']);
        }
        $data['slug'] = $slug;

        // Flags
        $data['contact_only'] = $request->boolean('contact_only');
        $data['price'] = $data['contact_only'] ? 0 : (int) ($data['price'] ?? 0);
        $op = $data['original_price'] ?? null;
        $data['original_price'] = ($op !== null && $op !== '') ? (int) $op : null;
        $data['rating']   = (int) ($data['rating'] ?? 5);
        $data['reviews']  = (int) ($data['reviews'] ?? 0);
        $dc = $data['discount'] ?? null;
        $data['discount'] = ($dc !== null && $dc !== '') ? (int) $dc : null;
        $data['is_hot']      = $request->boolean('is_hot');
        $data['is_new']      = $request->boolean('is_new');
        $data['is_featured'] = $request->boolean('is_featured');

        // Main image upload
        if ($request->hasFile('image')) {
            if ($existing?->image && str_starts_with($existing->image, 'products/')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        // Extra images: start from existing, remove deleted, add new
        $currentImages = $existing?->images ?? [];

        // Remove images that were deleted in the UI
        $removedJson = $data['removed_images'] ?? '';
        unset($data['removed_images']);
        $removed = ($removedJson !== '' && is_string($removedJson))
            ? (json_decode($removedJson, true) ?? [])
            : [];
        foreach ($removed as $path) {
            if (str_starts_with($path, 'products/')) {
                Storage::disk('public')->delete($path);
            }
        }
        $currentImages = array_values(array_diff($currentImages, $removed));

        // Upload new extra images
        unset($data['extra_images']);
        if ($request->hasFile('extra_images')) {
            foreach ($request->file('extra_images') as $file) {
                if (count($currentImages) >= 10) {
                    break;
                }
                $currentImages[] = $file->store('products', 'public');
            }
        }

        $data['images'] = count($currentImages) > 0 ? $currentImages : null;

        return $data;
    }

    private function deleteProductImages(Product $product): void
    {
        if ($product->image && str_starts_with($product->image, 'products/')) {
            Storage::disk('public')->delete($product->image);
        }
        foreach ($product->images ?? [] as $path) {
            if (str_starts_with($path, 'products/')) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
