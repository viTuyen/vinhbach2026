<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = Category::query()
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'description', 'image', 'product_count']);

        return response()->json([
            'data' => $categories,
        ]);
    }

    public function featuredProducts(): JsonResponse
    {
        $products = Product::query()
            ->with('category:id,name')
            ->where('is_featured', true)
            ->orderBy('id')
            ->limit(8)
            ->get([
                'id',
                'category_id',
                'name',
                'slug',
                'price',
                'original_price',
                'image',
                'rating',
                'reviews',
                'is_hot',
                'is_new',
                'discount',
            ])
            ->map(function (Product $product): array {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'originalPrice' => $product->original_price,
                    'image' => $product->image,
                    'category' => $product->category?->name ?? '',
                    'rating' => $product->rating,
                    'reviews' => $product->reviews,
                    'isHot' => $product->is_hot,
                    'isNew' => $product->is_new,
                    'discount' => $product->discount,
                ];
            });

        return response()->json([
            'data' => $products,
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $perPage = (int) $request->integer('per_page', 8);
        $perPage = max(1, min($perPage, 24));
        $categorySlug = $request->string('category')->toString();
        $search = trim($request->string('search')->toString());
        $sort = $request->string('sort', 'newest')->toString();

        $query = Product::query()
            ->with('category:id,name,slug');

        if ($categorySlug !== '') {
            $query->whereHas('category', function ($builder) use ($categorySlug): void {
                $builder->where('slug', $categorySlug);
            });
        }

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price');
                break;
            case 'price_desc':
                $query->orderByDesc('price');
                break;
            case 'rating_desc':
                $query->orderByDesc('rating')->orderByDesc('reviews');
                break;
            default:
                $sort = 'newest';
                $query->orderByDesc('id');
                break;
        }

        $paginated = $query->paginate($perPage)->appends($request->query());

        $data = $paginated->getCollection()->map(function (Product $product): array {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'originalPrice' => $product->original_price,
                'image' => $product->image,
                'category' => $product->category?->name ?? '',
                'categorySlug' => $product->category?->slug ?? '',
                'rating' => $product->rating,
                'reviews' => $product->reviews,
                'isHot' => $product->is_hot,
                'isNew' => $product->is_new,
                'discount' => $product->discount,
            ];
        });

        return response()->json([
            'data' => $data,
            'meta' => [
                'currentPage' => $paginated->currentPage(),
                'lastPage' => $paginated->lastPage(),
                'perPage' => $paginated->perPage(),
                'total' => $paginated->total(),
                'search' => $search,
                'sort' => $sort,
                'category' => $categorySlug,
            ],
        ]);
    }
}
