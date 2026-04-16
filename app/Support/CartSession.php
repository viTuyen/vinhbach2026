<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartSession
{
    private const KEY = 'shop_cart';

    /**
     * @return array<int, int> product_id => quantity
     */
    public static function quantities(): array
    {
        return Session::get(self::KEY, []);
    }

    public static function count(): int
    {
        return array_sum(self::quantities());
    }

    public static function add(int $productId, int $quantity = 1): void
    {
        $qty = max(1, min(99, $quantity));
        $all = self::quantities();
        $all[$productId] = ($all[$productId] ?? 0) + $qty;
        Session::put(self::KEY, $all);
    }

    public static function setQuantity(int $productId, int $quantity): void
    {
        $all = self::quantities();
        if ($quantity < 1) {
            unset($all[$productId]);
        } else {
            $all[$productId] = min(99, $quantity);
        }
        Session::put(self::KEY, $all);
    }

    public static function remove(int $productId): void
    {
        $all = self::quantities();
        unset($all[$productId]);
        Session::put(self::KEY, $all);
    }

    public static function clear(): void
    {
        Session::forget(self::KEY);
    }

    /**
     * @return Collection<int, object{product: Product, quantity: int, line_total: int}>
     */
    public static function lines(): Collection
    {
        $ids = array_keys(self::quantities());
        if ($ids === []) {
            return collect();
        }

        $products = Product::query()->with('category')->whereIn('id', $ids)->get()->keyBy('id');

        return collect(self::quantities())->map(function (int $qty, int $productId) use ($products) {
            $product = $products->get($productId);
            if (! $product) {
                return null;
            }

            $line = $qty * (int) $product->price;

            return (object) [
                'product' => $product,
                'quantity' => $qty,
                'line_total' => $line,
            ];
        })->filter()->values();
    }

    public static function total(): int
    {
        return (int) self::lines()->sum('line_total');
    }
}
