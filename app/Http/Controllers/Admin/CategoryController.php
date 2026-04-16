<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()->orderBy('name')->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        Category::query()->create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Đã tạo danh mục.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $this->validated($request, $category);
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Không xóa được: còn sản phẩm thuộc danh mục này.');
        }
        if ($category->image && str_starts_with($category->image, 'categories/')) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Đã xóa danh mục.');
    }

    private function validated(Request $request, ?Category $existing): array
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'slug'          => 'nullable|string|max:255',
            'description'   => 'nullable|string|max:2000',
            'image'         => 'nullable|image|max:5120',
            'product_count' => 'nullable|integer|min:0',
        ]);

        $slug = $data['slug'] ?? null;
        if (! is_string($slug) || $slug === '') {
            $slug = Str::slug($data['name']);
        }
        $data['slug']          = $slug;
        $data['product_count'] = (int) ($data['product_count'] ?? 0);

        if ($request->hasFile('image')) {
            if ($existing?->image && str_starts_with($existing->image, 'categories/')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
